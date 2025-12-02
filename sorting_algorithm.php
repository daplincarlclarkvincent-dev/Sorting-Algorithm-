<?php
/**
 * Bubble Sort Implementation with Swap Counter
 */

function bubbleSort($arr, $order = 'asc') {
    $n = count($arr);
    $swapCount = 0;
    
    // Bubble sort algorithm
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            // Determine if swap is needed based on order
            $shouldSwap = false;
            
            if ($order === 'asc' && $arr[$j] > $arr[$j + 1]) {
                $shouldSwap = true;
            } elseif ($order === 'desc' && $arr[$j] < $arr[$j + 1]) {
                $shouldSwap = true;
            }
            
            // Perform swap if needed
            if ($shouldSwap) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
                $swapCount++;
            }
        }
    }
    
    return [
        'sorted' => $arr,
        'swaps' => $swapCount
    ];
}

// Process form submission
$result = null;
$original = null;
$order = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get input from form
    $input = $_POST['numbers'] ?? '';
    $order = $_POST['order'] ?? 'asc';
    
    // Parse the input string into an array of integers
    $numbers = array_map('intval', array_filter(
        array_map('trim', explode(',', $input)),
        function($val) {
            return $val !== '';
        }
    ));
    
    if (!empty($numbers)) {
        $original = $numbers;
        $result = bubbleSort($numbers, $order);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bubble Sort - PHP</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
            max-width: 600px;
            width: 100%;
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }
        
        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .radio-group {
            display: flex;
            gap: 20px;
        }
        
        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        input[type="radio"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .result {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        
        .result-item {
            margin-bottom: 15px;
        }
        
        .result-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        
        .result-value {
            color: #555;
            font-family: 'Courier New', monospace;
            background: white;
            padding: 10px;
            border-radius: 4px;
            display: inline-block;
        }
        
        .swap-count {
            color: #667eea;
            font-weight: 700;
            font-size: 18px;
        }
        
        .example {
            background: #fff3cd;
            padding: 10px;
            border-radius: 4px;
            font-size: 13px;
            color: #856404;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔢 Bubble Sort Algorithm</h1>
        <p class="subtitle">Sort an array and count the swaps</p>
        
        <form method="POST">
            <div class="form-group">
                <label for="numbers">Enter Numbers (comma-separated):</label>
                <input 
                    type="text" 
                    id="numbers" 
                    name="numbers" 
                    placeholder="e.g., 9, 2, 7, 4, 3"
                    value="<?php echo htmlspecialchars($_POST['numbers'] ?? ''); ?>"
                    required
                >
                <div class="example">Example: 9, 2, 7, 4, 3</div>
            </div>
            
            <div class="form-group">
                <label>Sort Order:</label>
                <div class="radio-group">
                    <div class="radio-option">
                        <input 
                            type="radio" 
                            id="asc" 
                            name="order" 
                            value="asc"
                            <?php echo (!isset($_POST['order']) || $_POST['order'] === 'asc') ? 'checked' : ''; ?>
                        >
                        <label for="asc" style="margin: 0;">Ascending</label>
                    </div>
                    <div class="radio-option">
                        <input 
                            type="radio" 
                            id="desc" 
                            name="order" 
                            value="desc"
                            <?php echo (isset($_POST['order']) && $_POST['order'] === 'desc') ? 'checked' : ''; ?>
                        >
                        <label for="desc" style="margin: 0;">Descending</label>
                    </div>
                </div>
            </div>
            
            <button type="submit">Sort Array</button>
        </form>
        
        <?php if ($result !== null && $original !== null): ?>
            <div class="result">
                <div class="result-item">
                    <div class="result-label">Original Array:</div>
                    <div class="result-value">[<?php echo implode(', ', $original); ?>]</div>
                </div>
                
                <div class="result-item">
                    <div class="result-label">Sorted (<?php echo $order; ?>):</div>
                    <div class="result-value">[<?php echo implode(', ', $result['sorted']); ?>]</div>
                </div>
                
                <div class="result-item">
                    <div class="result-label">Total Swaps:</div>
                    <div class="result-value swap-count"><?php echo $result['swaps']; ?></div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
