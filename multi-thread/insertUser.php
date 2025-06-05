<?php

$logFile = '/home/ben/personal/code/concurrency/app.log';
function logToFile($message)
{
    global $logFile;
    $timestamp = date("Y-m-d H:i:s");  // Current timestamp
    $logMessage = "[$timestamp] $message" . PHP_EOL;

    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

logToFile("insertUser.php script execution started.");

function insertUser($users, $batch_name)
{
    global $logFile;
    // Database connection details
    $host = 'localhost';
    $port = '5432';
    $userDb = 'postgres';
    $password = 'postgres';
    $dbname = 'concurrency';
    $db = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $userDb, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "INSERT INTO users (name) VALUES (:name)";
    try {
        foreach ($users as $index => $user) {
            logToFile("batch_name $batch_name, index => $index");
            sleep(2);
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':name', $user['name']);
            $stmt->execute();
        }
        logToFile("User inserted successfully: " . json_encode($users));
    } catch (Exception $e) {
        logToFile("Error inserting user: " . json_encode($users) . " | Error: " . $e->getMessage());
    }
}

$users = json_decode($argv[1], true);  // The user data will be passed as a JSON string
$batch_name = $argv[2];
insertUser($users, $batch_name);

logToFile("insertUser.php script execution finished.");
