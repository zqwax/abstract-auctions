<?php
defined('APP') or die("Accesso negato");
class ModelRegister //Completa il nome
{
  private $dbm;
  //Inserisci il nome delle chiavi della tabella che vuoi gestire
  public $name;
  public $surname;
  public $email;
  public $passwordHash;
  public $role;

  public function __construct()
  {
    $this->dbm = new DBManager();
  }

  public function registerUser()
  {
    $dml = "INSERT INTO users(`name`,`surname`,`email`, `password`, `credit`, `role`, `verified`)
    VALUES(?, ?, ?, ?, ?, ?, 0)";
    $params = [$this->name, $this->surname, $this->email, $this->passwordHash, 0, $this->role];
    return $this->dbm->pex($dml, $params);
  }

  public function CheckNotDuplicates()
  {
    $dql = "SELECT COUNT(*) as `count`
            FROM `users`
            WHERE `email` = ?";
    $params = [$this->email];
    $result = $this->dbm->one($dql, $params);
    return $result->count == 0;
  }
}
