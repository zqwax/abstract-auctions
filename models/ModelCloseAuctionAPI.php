<?php
defined('APP') or die("Accesso negato");
class ModelCloseAuctionAPI //Completa il nome
{
  private $dbm;
  //Inserisci il nome delle chiavi della tabella che vuoi gestire
  public $id_auction;
  public $id_seller;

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
    if($id_buyer == NULL) return 0;
    $dml1 = "UPDATE users us
            SET us.credit = us.credit - (SELECT bi.offer
                                         FROM bids bi
                                         WHERE bi.id_auction = ?
                                         ORDER BY bi.offer DESC
                                         LIMIT 1
                                        )
            WHERE us.id_users = ?";
    $params1 = [$this->id_auction, $id_buyer];
    $dml2 = "UPDATE users us
            SET us.credit = us.credit + (SELECT bi.offer
                                         FROM bids bi
                                         WHERE bi.id_auction = ?
                                         ORDER BY bi.offer DESC
                                         LIMIT 1
                                        )
            WHERE us.id_users = ?";
    $params2 = [$this->id_auction, $this->id_seller];
    if($this->dbm->pex($dml1, $params1) && $this->dbm->pex($dml2, $params2)){
      return true;
    } else {
      return false;
    }
    //Abbassare credito top buyer della tabella offerte
    //Alzare il credito del venditore
  }

  public function getIdTopBuyer(){
    $dql = "SELECT bi.id_buyer as id
            FROM bids bi
            WHERE bi.id_auction = ?
            ORDER BY bi.offer DESC
            LIMIT 1;";
    $params = [$this->id_auction];
    return $this->dbm->one($dql, $params, 'assoc');
  }



  // Recupera un record dal database in base alla chiave primaria $id e
  // salva i dati nelle proprietà pubbliche della classe
  // Restituisce un valore booleano
  // Se ci sono dei problemi restituisce false (ma one fornisce un testo di errore)   
  // public function load($id)
  // {
  //   $dql = "";
  //   $params = [$id];
  //   if ($row = $this->dbm->one($dql, $params, 'assoc')) {
  //     foreach ($row as $key => $value) {
  //       if (property_exists($this, $key))
  //         $this->$key = $value;
  //     }
  //     return true;
  //   }
  //   return false;
  // }

  // Inserisce o cancella i dati nel database 
  // Restituisce un valore booleano
  // Se ci sono dei problemi restituisce false (ma pex fornisce un testo di errore)   
  // public function store()
  // {
  //   $dml = "";
  //   $params = [];
  //   return $this->dbm->pex($dml, $params);
  // }

  // Cancella il record dato il valore della chiave primaria
  // Restituisce un valore booleano
  // Se ci sono dei problemi restituisce false (ma pex fornisce un testo di errore)   
  // public function delete($id)
  // {
  //   $dml = "";
  //   $params = [];
  //   return $this->dbm->pex($dml, $params);
  // }

  // Controlla la presenza di un dato: può avere dei parametri oppure no. 
  // Restituisce un valore booleano
  // Se non trova i dati restituisce false (ma one fornisce un testo di errore) 
  // public function checkHome($id)
  // {
  //   // id di quello che devi cercare nella tabella che vuoi
  //   $dql = "SELECT COUNT(*) as `count` FROM `table` WHERE `key` = ?";
  //   $params = [];
  //   $result = $this->dbm->one($dql, $params);
  //   return $result->count > 0;
  // }

  // Restituisce un valore scalare
  // Se non trova i dati restituisce false (ma one fornisce un testo di errore) 
  // public function getHome()
  // {
  //   $dql = "SELECT `value` FROM `table` WHERE `key` = ?";
  //   $params = [];
  //   $result = $this->dbm->one($dql, $params);
  //   return $result->value;
  // }             
}
