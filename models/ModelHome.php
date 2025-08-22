<?php
defined('APP') or die("Accesso negato");
class ModelHome //Completa il nome
{
  private $dbm;
  //Inserisci il nome delle chiavi della tabella che vuoi gestire
  public $id_auction;

  public function __construct()
  {
    $this->dbm = new DBManager();
  }
  
  // Estrae una tabella dal database (non modifica le proprietà del modello) 
  // Restituisce una tabella asscociativa, ma si può cambiare il tipo
  // Se non trova i dati restituisce false (ma query fornisce un testo di errore) 

  public function getCategories(){
    $dql = "SELECT * FROM `categories` ORDER BY categories.name";
    $params = [];
    return $this->dbm->query($dql, $params, 'assoc');
  }

  public function dirAuctions($status = "")
  {
    if ($status == ""){
      $dql="SELECT au.id_auction AS 'id auction',
                    au.title AS 'title',
                    ca.name AS 'category',
                    au.status AS 'status',
                    au.price_base AS 'price base',
                    MAX(bi.offer) AS 'offer',
                    au.path_img AS 'path img',
                    au.end_date AS 'end date',
                    CONCAT(us.name,' ',us.surname) AS 'seller'
            FROM auctions au
            LEFT JOIN bids bi ON bi.id_auction=au.id_auction
            JOIN categories ca ON ca.id_category = au.id_category
            JOIN users us ON us.id_user= au.id_seller
            WHERE au.status LIKE 'open'
            GROUP BY au.id_auction";
    } else if($status == "closed") {
      $dql= " SELECT au.id_auction AS 'id auction',
                    au.title AS 'title',
                    ca.name AS 'category',
                    au.status AS 'status',
                    au.price_base AS 'price base',
                    MAX(bi.offer) AS 'offer',
                    au.path_img AS 'path img',
                    au.end_date AS 'end date',
                    CONCAT(us.name,' ',us.surname) AS 'seller'
              FROM auctions au
              LEFT JOIN bids bi ON bi.id_auction = au.id_auction
              JOIN categories ca ON ca.id_category = au.id_category
              JOIN users us ON us.id_user= au.id_seller
              WHERE au.status LIKE 'closed'
              GROUP BY au.id_auction";
    } else if($status == "all") {
      $dql= " SELECT au.id_auction AS 'id auction',
                    au.title AS 'title',
                    ca.name AS 'category',
                    au.status AS 'status',
                    au.price_base AS 'price base',
                    MAX(bi.offer) AS 'offer',
                    au.path_img AS 'path img',
                    au.end_date AS 'end date',
                    CONCAT(us.name,' ',us.surname) AS 'seller'
              FROM auctions au
              LEFT JOIN bids bi ON bi.id_auction = au.id_auction
              JOIN categories ca ON ca.id_category = au.id_category
              JOIN users us ON us.id_user= au.id_seller
              GROUP BY au.id_auction";
    }
    $params = [];
    return $this->dbm->query($dql, $params, 'assoc');
  }
}
