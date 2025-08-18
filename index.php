<?php
// Initial task collection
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

// Read input
$newDescription = trim(fgets(STDIN));
$newStatusString = trim(fgets(STDIN));

// Convert the status string to boolean and add the new task to the array
$newCompleted = ($newStatusString === "true");
$tasks[] = [
    "description" => $newDescription,
    "completed" => $newCompleted
];

// Display the updated task list in the required format
echo "Total tasks: " . count($tasks) . "\n";
for ($i = 0; $i < count($tasks); $i++) {
    $status = $tasks[$i]["completed"] ? "completed" : "pending";
    echo "Task " . $i . ": " . $tasks[$i]["description"] . " - Status: " . $status . "\n";
}
?>
