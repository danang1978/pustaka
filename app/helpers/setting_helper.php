<?php

function setting($key)
{

    static $settings = null;

    if($settings === null)
    {

        $database =
        new Database();

        $db =
        $database->connect();

        $query =
        $db->query(

            "SELECT *
             FROM settings"

        );

        $data =
        $query->fetchAll(PDO::FETCH_ASSOC);

        $settings = [];

        foreach($data as $row)
        {

            $settings[
                $row['setting_key']
            ] = $row['setting_value'];

        }

    }

    return $settings[$key] ?? null;

}