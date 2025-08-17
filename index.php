<?php
// Read input for three tasks
$task1_description = trim(fgets(STDIN));
$task1_status = trim(fgets(STDIN));
$task2_description = trim(fgets(STDIN));
$task2_status = trim(fgets(STDIN));
$task3_description = trim(fgets(STDIN));
$task3_status = trim(fgets(STDIN));

// TODO: Write your code here
// Convert status strings to boolean values
$task1_completed = ($task1_status === "true");
$task2_completed = ($task2_status === "true");
$task3_completed = ($task3_status === "true");

// Create the nested array structure $tasks
$tasks = [
    [
        "description" => $task1_description,
        "completed" => $task1_completed
    ],
    [
        "description" => $task2_description,
        "completed" => $task2_completed
    ],
    [
        "description" => $task3_description,
        "completed" => $task3_completed
    ]
];

// Display the total number of tasks and each task's information
echo "Total tasks: " . count($tasks) . "\n";

for ($i = 0; $i < count($tasks); $i++) {
    $status = $tasks[$i]["completed"] ? "completed" : "pending";
    echo "Task " . $i . ": " . $tasks[$i]["description"] . " - Status: " . $status . "\n";
}

?>
