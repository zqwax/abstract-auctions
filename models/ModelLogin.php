<?php
defined('APP') or die("Accesso negato");
class ModelLogin //Completa il nome
{
  private $dbm;
  public $email;
  //Inserisci il nome delle chiavi della tabella che vuoi gestire
  //public

  public function __construct()
  {
    $this->dbm = new DBManager();
  }


  // Controlla la presenza di email e password dell'utente nel database
  // Restituisce un valore booleano
  // Se non trova i dati restituisce false (ma one fornisce un testo di errore) 
  public function getPassword()
  {
    $dql = "SELECT users.password as pwhash FROM users WHERE email LIKE ?";
    $params = [$this->email];
    $result = $this->dbm->one($dql, $params);
    return $result->pwhash ?? "";
  }

  public function getUserData()
  {
    $dql = "SELECT `id_user`, `name`, `surname`, `role`,`email`, `timestamp` as 'creation_date'
            FROM `users`
            WHERE `email` = ?";
    $params = [$this->email];
    $result = $this->dbm->one($dql, $params, "assoc");
    return $result;
  }

  public function verifyUser()
  {
    $dml = "UPDATE users SET verified = true WHERE email = ?";
    $params = [$this->email];
    return $this->dbm->pex($dml, $params);
  }

  public function CheckVerified(){
    $dql = "SELECT verified FROM users WHERE email LIKE ?";
    $params = [$this->email];
    $result = $this->dbm->one($dql, $params);
    return $result->verified ?? false;
  }

}
