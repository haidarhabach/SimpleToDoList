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
    ]
];

// Read input
$format = trim(fgets(STDIN));

// TODO: Write your code here to iterate through tasks and display them based on the format
$index = 0;
foreach ($tasks as $task) {
    if ($format == "simple") {
        echo $index . ": " . $task["description"] . "\n";
    } else if ($format == "detailed") {
        $status = $task["completed"] ? "completed" : "pending";
        echo "Task " . $index . ": " . $task["description"] . " - Status: " . $status . "\n";
    }
    $index++;
}

echo "Displayed " . count($tasks) . " tasks in " . $format . " format";
?>
