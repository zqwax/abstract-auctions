<?php
defined('APP') or die("Accesso negato");
class ModelCreateAuction //Completa il nome
{
  private $dbm;
  //Inserisci il nome delle chiavi della tabella che vuoi gestire
  public $title;
  public $description;
  public $price_base;
  public $start_date;
  public $end_date;
  public $id_seller;
  public $name_category;
  public $path_img;
  public $status;
  public $id_category;

  public function __construct()
  {
    $this->dbm = new DBManager();
  }

  // Recupera un record dal database in base alla chiave primaria $id e
  // salva i dati nelle proprietà pubbliche della classe
  // Restituisce un valore booleano
  // Se ci sono dei problemi restituisce false (ma one fornisce un testo di errore)   
  public function load($id)
  {
    $dql = "";
    $params = [$id];
    if ($row = $this->dbm->one($dql, $params, 'assoc')) {
      foreach ($row as $key => $value) {
        if (property_exists($this, $key))
          $this->$key = $value;
      }
      return true;
    }
    return false;
  }

  // Inserisce o cancella i dati nel database 
  // Restituisce un valore booleano
  // Se ci sono dei problemi restituisce false (ma pex fornisce un testo di errore)   
  public function store()
  {
    $dml = "INSERT INTO `auctions` ( `id_category`,`status`,`price_base`,`title`, `description`,`path_img`,`start_date`,`end_date`,`id_seller`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $params = [$this->id_category, $this->status, $this->price_base, $this->title, $this->description, $this->path_img,$this->start_date, $this->end_date, $this->id_seller];
    return $this->dbm->pex($dml, $params);
  }

  public function getCategories(){
    $dql = "SELECT * FROM `categories`";
    $params = [];
    return $this->dbm->query($dql, $params, 'assoc');
  }
  public function getId_CategoryByName(){
    $dql = "SELECT categories.id_category as 'id_category' FROM `categories` WHERE categories.name = ?";
    $params = [$this->name_category];
    return $this->dbm->one($dql, $params,'assoc');
  }

  public function getLastId(){
    $dql = "SELECT id_auction as 'last' FROM `auctions` ORDER BY id_auction DESC LIMIT 1";
    $params = [];
    return $this->dbm->one($dql, $params,'assoc');
  }

}
