<?php
defined('APP') or die("Accesso negato");
class ModelDashboard //Completa il nome
{
  private $dbm;
  //Inserisci il nome delle chiavi della tabella che vuoi gestire
  public $id_auction;
  public $title;
  public $category;
  public $status;
  public $price_base;
  public $offer;
  public $path_img;
  public $end_date;
  public $seller;
  public $credit;
  public $user_id;

  public function __construct()
  {
    $this->dbm = new DBManager();
  }
  
  // Estrae una tabella dal database (non modifica le proprietà del modello) 
  // Restituisce una tabella asscociativa, ma si può cambiare il tipo
  // Se non trova i dati restituisce false (ma query fornisce un testo di errore) 

  public function my_auctions_open(){
    $dql="  SELECT au.id_auction AS 'id auction',
                au.title AS 'title',
                ca.name AS 'category',
                au.price_base AS 'price base',
                MAX(bi.offer) AS 'offer',
                COUNT(bi.offer) AS 'n_offer',
                au.end_date AS 'end date'
            FROM auctions au
            LEFT JOIN bids bi ON bi.id_auction = au.id_auction
            JOIN categories ca ON ca.id_category = au.id_category
            WHERE au.status = 'open' AND au.id_seller = ?
            GROUP BY au.id_auction";
    $params = [$this->user_id];
    return $this->dbm->query($dql, $params, 'assoc');
  }

  public function my_gains(){
    $dql = " SELECT SUM(subquery.guadagno) as 'guadagno'
             FROM (
             	    SELECT MAX(bi.offer) AS 'guadagno'
             	    FROM auctions au
             	    JOIN bids bi USING(id_auction)
             	    WHERE au.status = 'closed' AND au.id_seller = ?
             	    GROUP BY au.id_auction
                ) AS subquery;";
    $params = [$this->user_id];
    return $this->dbm->one($dql, $params, 'assoc');
  }

  public function my_total_win(){
    $dql = " SELECT SUM(subquery.costo) as 'costo'
             FROM ( 
                  SELECT MAX(bi.offer) AS 'costo'
                  FROM auctions au
                  JOIN bids bi ON au.id_auction = bi.id_auction
                  WHERE au.status = 'closed'
                  GROUP BY au.id_auction
                  HAVING (SELECT bi.id_buyer as id
                          FROM bids bi
                          WHERE bi.id_auction = au.id_auction
                          ORDER BY bi.offer DESC
                          LIMIT 1) = ?
                  ) AS subquery;";
    $params = [$this->user_id];
    return $this->dbm->one($dql, $params, 'assoc');
  }

  public function my_auctions_closed(){
    $dql="  SELECT au.id_auction AS 'id',
                au.title AS 'title',
                ca.name AS 'category',
                au.end_date AS 'end date',
                MAX(bi.offer) AS 'guadagno',
                COUNT(bi.offer) AS 'n_offer'
            FROM auctions au
            LEFT JOIN bids bi ON bi.id_auction = au.id_auction
            JOIN categories ca ON ca.id_category = au.id_category
            WHERE au.status = 'closed' AND au.id_seller = ?
            GROUP BY au.id_auction";
    $params = [$this->user_id];
    return $this->dbm->query($dql, $params, 'assoc');
  }

  public function my_offers(){
    $dql="SELECT DISTINCT au.id_auction AS 'id',
                          au.title AS 'title',
                          ca.name AS 'category',
                          au.end_date AS 'end date',
                          (SELECT bi.offer
                           FROM bids bi
           	               WHERE bi.id_auction = au.id_auction
                           ORDER BY bi.offer DESC
                           LIMIT 1) AS 'offerta massima',
                          IF((SELECT bi.id_buyer
                              FROM bids bi
                              WHERE bi.id_auction = au.id_auction
                              ORDER BY bi.offer DESC
                              LIMIT 1
                            ) = ?, 'Si', 'No') as 'Winner'
          FROM auctions au
          JOIN bids bi ON au.id_auction = bi.id_auction AND bi.id_buyer = ?
          JOIN categories ca ON ca.id_category = au.id_category
          WHERE au.status = 'open'";
    $params = [$this->user_id, $this->user_id];
    return $this->dbm->query($dql, $params, 'assoc');
  }

  public function my_win(){
    $dql = "SELECT au.id_auction AS 'id',
                au.title AS 'title',
                ca.name AS 'category',
                au.end_date AS 'end date',
                MAX(bi.offer) AS 'costo'
            FROM auctions au
            JOIN bids bi ON au.id_auction = bi.id_auction
            JOIN categories ca ON ca.id_category = au.id_category
            WHERE au.status = 'closed'
            GROUP BY au.id_auction
            HAVING (SELECT bi.id_buyer as id
                    FROM bids bi
                    WHERE bi.id_auction = au.id_auction
                    ORDER BY bi.offer DESC
                    LIMIT 1) = ?";
    $params = [$this->user_id];
    return $this->dbm->query($dql, $params, 'assoc');
  }

  public function updateCredit(){
    $dml="UPDATE users
          SET credit = credit + ?
          WHERE id_user = ?";
    $params=[$this->credit, $this->user_id];
    return $this->dbm->pex($dml, $params);
    
  }

  public function closeAuction(){
    $dml = "UPDATE auctions
            SET `status` = 'closed'
            WHERE id_auction = ?";
    $params = [$this->id_auction];
    return $this->dbm->pex($dml, $params);
  }

  public function getAvailableCredit(){
    $dql="SELECT us.credit as credit, SUM(sub.max_offer) as credit_blocked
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
