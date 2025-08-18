<?php
// Read input
$input = trim(fgets(STDIN));

// Initialize task collections based on input
if ($input == "empty") {
    $tasks = [];
} else {
    $tasks = [
        [
            "description" => "Buy groceries",
            "completed" => false
        ],
        [
            "description" => "Walk the dog", 
            "completed" => true
        ]
    ];
}

// Check if tasks array is empty using count() function
if (count($tasks) == 0) {
    echo "No tasks available. Your to-do list is empty!\n";
    echo "Total tasks: 0";
} else {
    // Display all tasks
    for ($i = 0; $i < count($tasks); $i++) {
        $status = $tasks[$i]["completed"] ? "completed" : "pending";
        echo "Task " . $i . ": " . $tasks[$i]["description"] . " - Status: " . $status . "\n";
    }
    
    // Calculate completed and pending counts
    $completed = 0;
    $pending = 0;
    
    for ($i = 0; $i < count($tasks); $i++) {
        if ($tasks[$i]["completed"]) {
            $completed++;
        } else {
            $pending++;
        }
    }
    
    echo "Total tasks: " . count($tasks) . ", Completed: " . $completed . ", Pending: " . $pending;
}
?>
