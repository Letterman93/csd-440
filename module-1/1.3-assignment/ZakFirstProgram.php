<?php
/*
 * Author: Zak Nizam
 * Date: December 2, 2026
 * Course: CSD 440 - Server-Side Scripting
 * Assignment: Module 1.3 Programming Assignment
 * Purpose: Use PHP to display a greeting and calculate total study time.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My First PHP Program</title>
    <style>
        body {
            max-width: 42rem;
            margin: 3rem auto;
            padding: 0 1.25rem;
            font-family: system-ui, sans-serif;
            line-height: 1.5;
            color: #182737;
        }

        section {
            margin-top: 1.5rem;
            padding-left: 1rem;
            border-left: 3px solid #176b78;
        }

        h2 {
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <main>
        <h1>My First PHP Program</h1>
        <p>CSD 440 | Module 1.3</p>

        <section>
            <h2>Greeting</h2>
            <?php
            // Insert the name into an HTML paragraph on the server.
            $studentName = 'Zak';
            echo '<p>Hello, ' . htmlspecialchars($studentName, ENT_QUOTES, 'UTF-8') . '!</p>';
            ?>
        </section>

        <section>
            <h2>Study time</h2>
            <?php
            // Multiply the number of study sessions by the minutes in each session.
            $sessions = 3;
            $minutesPerSession = 45;
            $totalMinutes = $sessions * $minutesPerSession;
            echo "<p>$sessions sessions at $minutesPerSession minutes each: <strong>$totalMinutes minutes</strong>.</p>";
            ?>
        </section>
    </main>
</body>
</html>
