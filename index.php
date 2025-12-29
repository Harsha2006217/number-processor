<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Initialize database
$database = new Database();
$conn = $database->getConnection();

// Initialize variables
$result = null;
$error = null;
$welcomeMessage = "Welcome to the Number Processor!";
$currentNumber = null;
$showOperations = false;

// Check if user wants to exit
if (isset($_POST['action']) && $_POST['action'] == 'exit') {
    session_destroy();
    $result = "Thank you for using Number Processor! Goodbye!";
    $showOperations = false;
}

// Process number input
if (isset($_POST['submit_number'])) {
    $input = trim($_POST['number_input']);
    
    // Check for exit command
    if (strtolower($input) === 'exit') {
        $result = "Thank you for using Number Processor! Goodbye!";
        $showOperations = false;
        if ($currentNumber !== null) {
            logOperation($conn, $currentNumber, 'exit', 'User exited');
        }
    } 
    // Validate input
    elseif (validateInteger($input)) {
        $currentNumber = (int)$input;
        $_SESSION['current_number'] = $currentNumber;
        $showOperations = true;
        $result = "Valid number entered: <strong>$currentNumber</strong>. Please choose an operation.";
    } else {
        $error = "Invalid input. Please enter a valid integer or 'exit'.";
    }
}

// Process operation
if (isset($_POST['submit_operation'])) {
    $operation = $_POST['operation'];
    $currentNumber = $_SESSION['current_number'] ?? null;
    
    if ($currentNumber !== null) {
        switch ($operation) {
            case 'double':
                $operationResult = doubleNumber($currentNumber);
                $operationType = 'double';
                $resultText = "Double of $currentNumber is $operationResult";
                break;
                
            case 'square':
                $operationResult = squareNumber($currentNumber);
                $operationType = 'square';
                $resultText = "Square of $currentNumber is $operationResult";
                break;
                
            case 'even_odd':
                $checkResult = checkEvenOdd($currentNumber);
                $operationType = 'even_odd_check';
                $resultText = "The number $currentNumber is $checkResult";
                break;
                
            default:
                $error = "Invalid operation selected.";
                break;
        }
        
        if (isset($resultText)) {
            $result = $resultText;
            // Log the operation
            logOperation($conn, $currentNumber, $operationType, $resultText);
        }
    }
}

// Handle continue/not continue
if (isset($_POST['continue_choice'])) {
    if ($_POST['continue_choice'] === 'yes') {
        $showOperations = true;
        $result = "Continuing with number: <strong>{$_SESSION['current_number']}</strong>";
    } else {
        $showOperations = false;
        $currentNumber = null;
        unset($_SESSION['current_number']);
        $result = "Ready for a new number!";
    }
}

// Get operation history
$history = getOperationHistory($conn, 10);
?>

<div class="container mt-5">
    <!-- Welcome Section -->
    <div class="welcome-section text-center mb-5 animate-fade-in">
        <h1 class="display-4 gradient-text">🔢 Number Processor</h1>
        <p class="lead text-muted">An advanced number processing system with beautiful interface</p>
        
        <div class="welcome-card card border-0 shadow-lg mt-4">
            <div class="card-body">
                <h2 class="card-title"><?php echo $welcomeMessage; ?></h2>
                <p class="card-text">Enter an integer number or type 'exit' to quit the program.</p>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Processor Section -->
        <div class="col-lg-8">
            <div class="processor-card card border-0 shadow-lg">
                <div class="card-header bg-gradient-primary text-white">
                    <h3 class="mb-0"><i class="fas fa-calculator me-2"></i>Number Processor</h3>
                </div>
                
                <div class="card-body">
                    <!-- Error Display -->
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Result Display -->
                    <?php if ($result): ?>
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle me-2"></i><?php echo $result; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Number Input Form -->
                    <?php if (!$showOperations): ?>
                        <form method="POST" action="" class="input-form">
                            <div class="mb-4">
                                <label for="numberInput" class="form-label h5">
                                    <i class="fas fa-keyboard me-2"></i>Enter Your Number
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-gradient-primary text-white">
                                        <i class="fas fa-hashtag"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control form-control-lg" 
                                           id="numberInput" 
                                           name="number_input" 
                                           placeholder="Enter integer or 'exit'"
                                           required
                                           autofocus>
                                    <button class="btn btn-gradient-primary btn-lg" 
                                            type="submit" 
                                            name="submit_number">
                                        <i class="fas fa-paper-plane me-2"></i>Submit
                                    </button>
                                </div>
                                <div class="form-text mt-2">
                                    <i class="fas fa-lightbulb me-1"></i> 
                                    You can type 'exit' at any time to quit the program
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>
                    
                    <!-- Operations Form -->
                    <?php if ($showOperations): ?>
                        <div class="operations-section">
                            <h4 class="mb-4">
                                <i class="fas fa-sliders-h me-2"></i>
                                Choose Operation for: 
                                <span class="badge bg-primary fs-5"><?php echo $currentNumber; ?></span>
                            </h4>
                            
                            <form method="POST" action="" class="operations-form">
                                <div class="row g-4">
                                    <!-- Double Operation -->
                                    <div class="col-md-4">
                                        <div class="operation-card card h-100 border-0 shadow-sm hover-lift">
                                            <div class="card-body text-center">
                                                <div class="operation-icon mb-3">
                                                    <i class="fas fa-times-circle fa-3x text-primary"></i>
                                                </div>
                                                <h5 class="card-title">Double</h5>
                                                <p class="card-text text-muted small">
                                                    Multiply the number by 2
                                                </p>
                                                <button type="submit" 
                                                        name="submit_operation" 
                                                        value="double"
                                                        class="btn btn-outline-primary w-100"
                                                        onclick="document.querySelector('[name=operation]').value='double'">
                                                    <i class="fas fa-bolt me-2"></i>Calculate
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Square Operation -->
                                    <div class="col-md-4">
                                        <div class="operation-card card h-100 border-0 shadow-sm hover-lift">
                                            <div class="card-body text-center">
                                                <div class="operation-icon mb-3">
                                                    <i class="fas fa-superscript fa-3x text-success"></i>
                                                </div>
                                                <h5 class="card-title">Square</h5>
                                                <p class="card-text text-muted small">
                                                    Multiply the number by itself
                                                </p>
                                                <button type="submit" 
                                                        name="submit_operation" 
                                                        value="square"
                                                        class="btn btn-outline-success w-100"
                                                        onclick="document.querySelector('[name=operation]').value='square'">
                                                    <i class="fas fa-calculator me-2"></i>Calculate
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Even/Odd Check -->
                                    <div class="col-md-4">
                                        <div class="operation-card card h-100 border-0 shadow-sm hover-lift">
                                            <div class="card-body text-center">
                                                <div class="operation-icon mb-3">
                                                    <i class="fas fa-divide fa-3x text-warning"></i>
                                                </div>
                                                <h5 class="card-title">Even/Odd Check</h5>
                                                <p class="card-text text-muted small">
                                                    Check if number is even or odd
                                                </p>
                                                <button type="submit" 
                                                        name="submit_operation" 
                                                        value="even_odd"
                                                        class="btn btn-outline-warning w-100"
                                                        onclick="document.querySelector('[name=operation]').value='even_odd'">
                                                    <i class="fas fa-check-circle me-2"></i>Check
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <input type="hidden" name="operation" value="">
                                
                                <!-- Continue Options -->
                                <div class="continue-section mt-5 pt-4 border-top">
                                    <h5 class="mb-3">
                                        <i class="fas fa-redo me-2"></i>Continue Options
                                    </h5>
                                    <div class="d-flex gap-3">
                                        <button type="submit" 
                                                name="continue_choice" 
                                                value="yes"
                                                class="btn btn-gradient-success flex-fill">
                                            <i class="fas fa-sync-alt me-2"></i>Continue with Same Number
                                        </button>
                                        <button type="submit" 
                                                name="continue_choice" 
                                                value="no"
                                                class="btn btn-gradient-secondary flex-fill">
                                            <i class="fas fa-plus-circle me-2"></i>Enter New Number
                                        </button>
                                        <button type="submit" 
                                                name="action" 
                                                value="exit"
                                                class="btn btn-gradient-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>Exit Program
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="quick-actions mt-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <button class="btn btn-outline-info w-100" onclick="quickInput(42)">
                            <i class="fas fa-magic me-2"></i>Try 42
                        </button>
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-outline-info w-100" onclick="quickInput(100)">
                            <i class="fas fa-bolt me-2"></i>Try 100
                        </button>
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-outline-info w-100" onclick="quickInput(-7)">
                            <i class="fas fa-snowflake me-2"></i>Try -7
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- History Sidebar -->
        <div class="col-lg-4">
            <div class="history-card card border-0 shadow-lg h-100">
                <div class="card-header bg-gradient-secondary text-white">
                    <h3 class="mb-0"><i class="fas fa-history me-2"></i>Recent Operations</h3>
                </div>
                
                <div class="card-body">
                    <?php if (!empty($history)): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($history as $record): ?>
                                <div class="list-group-item border-0 py-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <span class="badge bg-primary rounded-pill me-2">
                                                <?php echo $record['user_input']; ?>
                                            </span>
                                            <strong><?php echo ucfirst(str_replace('_', ' ', $record['operation_type'])); ?></strong>
                                        </div>
                                        <small class="text-muted">
                                            <?php echo timeAgo($record['created_at']); ?>
                                        </small>
                                    </div>
                                    <div class="mt-2 text-muted small">
                                        <i class="fas fa-arrow-right me-1"></i>
                                        <?php echo $record['result']; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-history fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No operations recorded yet</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="card-footer bg-transparent">
                    <button class="btn btn-outline-secondary w-100" onclick="refreshHistory()">
                        <i class="fas fa-sync-alt me-2"></i>Refresh History
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics -->
    <div class="stats-section mt-5">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-gradient-info text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-calculator fa-2x mb-3"></i>
                        <h3><?php echo getTotalOperations($conn); ?></h3>
                        <p class="mb-0">Total Operations</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-gradient-success text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-bolt fa-2x mb-3"></i>
                        <h3><?php echo getMostUsedOperation($conn); ?></h3>
                        <p class="mb-0">Most Used Operation</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-gradient-warning text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-line fa-2x mb-3"></i>
                        <h3><?php echo getAverageNumber($conn); ?></h3>
                        <p class="mb-0">Average Number</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-gradient-danger text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-star fa-2x mb-3"></i>
                        <h3><?php echo getLargestNumber($conn); ?></h3>
                        <p class="mb-0">Largest Number</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>