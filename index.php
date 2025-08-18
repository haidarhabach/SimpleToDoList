<?php
// Task collection
$tasks = [
    [
        "description" => "Buy groceries",
        "completed" => false
    ],
    [
        "description" => "Walk the dog", 
        "completed" => true
    ],
    [
        "description" => "Read a book",
        "completed" => false
    ],
    [
        "description" => "Exercise",
        "completed" => true
    ],
    [
        "description" => "Clean house",
        "completed" => false
    ]
];

// Read input
$taskIndex = trim(fgets(STDIN));

// Convert the task index to integer
$index = (int)$taskIndex;

// Store the removed task description
$removedTask = $tasks[$index]["description"];

// Remove the task using unset()
unset($tasks[$index]);

// Reindex the array using array_values()
$tasks = array_values($tasks);

// Display the removed task
echo "Removed task: " . $removedTask . "\n";

// Display remaining tasks
foreach ($tasks as $i => $task) {
    $status = $task["completed"] ? "completed" : "pending";
    echo "Task " . $i . ": " . $task["description"] . " - Status: " . $status . "\n";
}

// Display summary
echo "Remaining tasks: " . count($tasks) . "\n";
?>
