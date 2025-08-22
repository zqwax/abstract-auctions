<?php
defined('APP') or die("Accesso negato");
class ModelTemplate //Completa il nome
{
  private $dbm;
  //Inserisci il nome delle chiavi della tabella che vuoi gestire
  public $id_auction;
  public $id_seller;
  public $id_buyer;

  public function __construct()
  {
    $this->dbm = new DBManager();
  }
  
  // Estrae una tabella dal database (non modifica le proprietà del modello) 
  // Restituisce una tabella asscociativa, ma si può cambiare il tipo
  // Se non trova i dati restituisce false (ma query fornisce un testo di errore) 

  public function closeAuction(){
    $dml = "UPDATE auctions
            SET `status` = 'closed'
            WHERE id_auction = ?";
    $params = [$this->id_auction];
    return $this->dbm->pex($dml, $params);
  }

  public function dirAuctionsDate(){
    $dql = "SELECT *
            FROM auctions au
            WHERE au.status = 'open'";
    return $this->dbm->query($dql, [], 'assoc');
  }

  public function switchCredit(){
    $id_buyer = $this->getIdTopBuyer();
    if($id_buyer == "no")return 0;
    $max_offer = $this->getMaxOffer()['offer'];
    $dml1 = "UPDATE users us
            SET us.credit = us.credit - $max_offer
            WHERE us.id_user = ?";
    $params1 = [$id_buyer];
    $credit_to_seller = $max_offer / 100 * 85;
    $mancia = $max_offer - $credit_to_seller;
    $dml2 = "UPDATE users us
            SET us.credit = us.credit + $credit_to_seller
            WHERE us.id_user = ?";
    $params2 = [$this->id_seller];
    $dml3 = "UPDATE users us
            SET us.credit = us.credit + $mancia
            WHERE us.id_user = 50";
    if($this->dbm->pex($dml1, $params1) && $this->dbm->pex($dml2, $params2) && $this->dbm->pex($dml3, [])){
      return true;
    } else {
      return false;
    }
  }

  public function getAvailableCredit(){
    $dql="SELECT us.credit,  SUM(sub.max_offer) as available_credit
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
        
    $params=[$this->id_buyer];
    return $this->dbm->one($dql,$params,'assoc');
  }

  public function getIdTopBuyer(){
    $dql = "SELECT bi.id_buyer as id
            FROM bids bi
            WHERE bi.id_auction = ?
            ORDER BY bi.offer DESC
            LIMIT 1;";
    $params = [$this->id_auction];
    return $this->dbm->one($dql, $params, 'assoc')['id'] ?? "no";
  }

  public function getMaxOffer(){
    $dql = "SELECT bi.offer as offer
            FROM bids bi
            WHERE bi.id_auction = ?
            ORDER BY bi.offer DESC
            LIMIT 1;";
    $params = [$this->id_auction];
    return $this->dbm->one($dql, $params, 'assoc');
  }

     
}
