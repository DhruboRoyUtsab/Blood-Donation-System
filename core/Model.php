<?php
/**
 * Base Model
 * All Models (User, BloodRequest, Donation) extend this class
 * to get shared DB access.
 */
class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = getDBConnection();
    }
}
