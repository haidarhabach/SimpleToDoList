<?php
// Predefined task collection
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
        "completed" => false
    ]
];

// Read input
$taskIndex = trim(fgets(STDIN));
$newStatus = trim(fgets(STDIN));

// Convert inputs to appropriate types
$index = (int)$taskIndex;
$completed = ($newStatus === "true");

// Update the task
$tasks[$index]["completed"] = $completed;

// Display the updated task message
$statusText = $completed ? "completed" : "pending";
echo "Updated task " . $index . ": " . $tasks[$index]["description"] . " - Status changed to " . $statusText . "\n";

// Display all tasks with their status
foreach ($tasks as $i => $task) {
    $taskStatus = $task["completed"] ? "completed" : "pending";
    echo "Task " . $i . ": " . $task["description"] . " - Status: " . $taskStatus . "\n";
}

// Count completed and pending tasks
$completedCount = 0;
$pendingCount = 0;
foreach ($tasks as $task) {
    if ($task["completed"]) {
        $completedCount++;
    } else {
        $pendingCount++;
    }
}

// Display the summary
echo "Total tasks: " . count($tasks) . ", Completed: " . $completedCount . ", Pending: " . $pendingCount;
?>
