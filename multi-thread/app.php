<?php

$logFile = '/home/ben/personal/code/concurrency/app.log';

function logToFile($message)
{
    global $logFile;
    $timestamp = date("Y-m-d H:i:s");  // Current timestamp
    $logMessage = "[$timestamp] $message" . PHP_EOL;
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

logToFile("Script execution started.");

$users = [
    ['name' => 'John Doe'],
    ['name' => 'Jane Smith'],
    ['name' => 'Alice Johnson'],
    ['name' => 'Bob Brown'],
    ['name' => 'Charlie White'],
    ['name' => 'David Green'],
    ['name' => 'Eve Black'],
    ['name' => 'Frank Blue'],
    ['name' => 'Grace Red'],
    ['name' => 'Hannah Purple']
];

function processUsersConcurrently($users)
{
    $batchSize = 5; // Number of users to process concurrently
    $batches = array_chunk($users, $batchSize); // Split users into batches of 5

    $commands = [];
    foreach ($batches as $index => $batch) {
        logToFile("Starting batch with " . count($batch) . " users.");
        $batch_name = "batch_$index";
        $command = "php /home/ben/personal/code/concurrency/insertUser.php '" . json_encode($batch) . "' '$batch_name'";
        $commands[] = $command;
    }

    foreach ($commands as $command) {
        logToFile("Executing command: $command");
        exec($command . " > /home/ben/personal/code/concurrency/app.log 2>&1 &");
    }
    logToFile("Batch execution started for " . count($batch) . " users.");
}

processUsersConcurrently($users);
logToFile("Script execution finished.");
