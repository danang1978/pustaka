<?php

function activityLog($activity)
{

    if(!class_exists('Database'))
    {
        return;
    }

    $database = new Database();

    $db = $database->connect();

    if(!$db)
    {
        return;
    }

    $user_id =
    $_SESSION['user_id'] ?? 0;

    $ip =
    $_SERVER['REMOTE_ADDR'] ?? '';

    $agent =
    $_SERVER['HTTP_USER_AGENT'] ?? '';

    $query = $db->prepare(

        "INSERT INTO activity_logs
        (
            user_id,
            activity,
            ip_address,
            user_agent,
            created_at
        )

        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            NOW()
        )"

    );

    $query->execute([
        $user_id,
        $activity,
        $ip,
        $agent
    ]);

}