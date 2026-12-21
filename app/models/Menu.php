<?php

class Menu {

    private $db;

    public function __construct()
    {

        $database = new Database();

        $this->db =
        $database->connect();

    }

   public function getMenuByRole($role_id)
{

    $query =
    $this->db->prepare(

        "SELECT

        m.*

        FROM role_menu_access rma

        LEFT JOIN menus m
        ON m.id = rma.menu_id

        WHERE rma.role_id=?

        AND m.is_active='yes'

        ORDER BY
        m.parent_id ASC,
        m.urutan ASC"

    );

    $query->execute([$role_id]);

    return $query->fetchAll(
        PDO::FETCH_ASSOC
    );

}

}