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
        "completed" => true
    ],
    [
        "description" => "Clean house",
        "completed" => false
    ],
    [
        "description" => "Call mom",
        "completed" => true
    ]
];

// Read filter type input
$filterType = trim(fgets(STDIN));

// TODO: Write your code below
// Use foreach loop to iterate through tasks
// Use conditional logic to filter tasks based on completion status
// Display results in the required format

echo "Showing $filterType tasks:\n";

$count = 0;
foreach ($tasks as $index => $task) {
    if (($filterType == "completed" && $task["completed"] == true) || 
        ($filterType == "pending" && $task["completed"] == false)) {
        echo "Task $index: " . $task["description"] . "\n";
        $count++;
    }
}

$totalTasks = count($tasks);
echo "Found $count $filterType tasks out of $totalTasks total tasks";
?>
