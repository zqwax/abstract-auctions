<?php
defined('APP') or die("Accesso negato");
class ModelAuction //Completa il nome
{
  
  private $dbm;
  public $id_auction;
  public $user_id;
  public $offerAmount;

  public function __construct()
  {
    $this->dbm = new DBManager();
  }
  
  // Estrae una tabella dal database (non modifica le proprietà del modello) 
  // Restituisce una tabella asscociativa, ma si può cambiare il tipo
  // Se non trova i dati restituisce false (ma query fornisce un testo di errore) 

  public function updateEndDate($newDate){
    $dml = "UPDATE auctions au
            SET au.end_date = '$newDate'
            WHERE au.id_auction = ?";
    $params = [$this->id_auction];
    return $this->dbm->pex($dml, $params);
  }

  public function getEndDate(){
    $dql="SELECT au.end_date as `end_date`
          FROM auctions au WHERE au.id_auction = ?";
      $params=[$this->id_auction];
      return $this->dbm->one($dql,$params,'assoc');
  }

  public function auction_info(){
    $dql= "SELECT au.title AS 'title',
                  au.description AS 'description',
                  ca.name AS 'category',
                  au.status AS 'status',
                  au.price_base AS 'price base',
                  MAX(bi.offer) AS 'offer',
                  au.end_date AS 'end_date',
                  CONCAT(us.name,' ',us.surname) AS 'seller'
          FROM auctions au
          LEFT JOIN bids bi ON bi.id_auction = au.id_auction
          JOIN categories ca ON ca.id_category = au.id_category
          JOIN users us ON us.id_user= au.id_seller
          WHERE au.id_auction LIKE ?";
    $params = [$this->id_auction];
    return $this->dbm->query($dql, $params, 'assoc');
  }

  public function auction_img(){
    $dql= "SELECT path_img AS 'img',
                  title AS 'title'
          FROM auctions 
          WHERE id_auction LIKE ?";
    $params = [$this->id_auction];
    return $this->dbm->query($dql, $params, 'assoc');
  }

  public function insertOffer(){
    $dml = "INSERT INTO bids (id_buyer, id_auction, offer, `timestamp`)
            VALUES (?, ?, ?, NOW())";
    $params = [$_SESSION['userdata']['id_user'], $this->id_auction, $this->offerAmount];
    return $this->dbm->pex($dml, $params);
  }

  #Non funziona con le aste vuote
  public function lastOfferData(){
    $dql = "SELECT bi.offer AS 'offer',
                   au.price_base AS 'price_base',
                   bi.id_buyer AS 'id_buyer'
            FROM auctions au
            LEFT JOIN bids bi ON au.id_auction = bi.id_auction
            WHERE au.id_auction = ?
            ORDER BY bi.offer DESC
            LIMIT 1";
    $params = [$this->id_auction];
    return $this->dbm->one($dql, $params, 'assoc');
  }

  public function getEmailById(){
    $dql = "SELECT us.email AS 'email'
            FROM users us
            WHERE us.id_user = ?";
    $params = [$this->user_id];
    $result = $this->dbm->one($dql, $params, 'assoc');
    return $result['email'];
  }

  public function getAvailableCredit(){
    $dql="SELECT us.credit as credit,  SUM(sub.max_offer) as available_credit
            FROM users us
            LEFT JOIN (SELECT (SELECT bi.id_buyer as id
                               FROM bids bi
                                WHERE bi.id_auction = au.id_auction
                               ORDER BY bi.offer DESC
                               LIMIT 1)  as 'idMaxBuyer',
                             MAX(bi.offer) as max_offer,
                             au.id_auction as 'id_auction'
                       FROM  bids bi
                       JOIN auctions au USING(id_auction)
                       WHERE au.status= 'open'
                       GROUP BY au.id_auction) as sub ON sub.idMaxBuyer = us.id_user
            WHERE us.id_user = ?;";
      $params=[$this->user_id];
      return $this->dbm->one($dql,$params,'assoc');
  }             
}
