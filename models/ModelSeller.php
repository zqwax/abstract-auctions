<?php
defined('APP') or die("Accesso negato");
class ModelSeller //Completa il nome
{
  private $dbm;
  //Inserisci il nome delle chiavi della tabella che vuoi gestire
  public $id_user;

  public function __construct()
  {
    $this->dbm = new DBManager();
  }

  public function becomeSeller(){
    $dml = "UPDATE `users`
            SET `role` = 'seller'
            WHERE `id_user` = ?";
    $params = [$this->id_user];
    return $this->dbm->pex($dml, $params);
  }
}
