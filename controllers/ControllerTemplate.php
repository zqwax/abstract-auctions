<?php
defined('APP') or die();
//Modifica il nome del componente (Courses)
require_once "models/ModelTemplate.php";

//Modifica il nome della classe
class ControllerTemplate
{
  public $view;
  public $model;

  public function __construct()
  {
    $this->view = 'Template'; //Inserisci il nome del componente    
    $this->model = new ModelTemplate(); //Modifica il nome del costruttore    
  }

  public function checkEndDate(){
    $open_auctions = $this->model->dirAuctionsDate();
   
    if(!isset($open_auctions[0])) return;
    foreach($open_auctions as $auction){
      $now = new DateTime("now", new DateTimeZone("Europe/Rome"));
      $end_date= new DateTime($auction['end_date'], new DateTimeZone("Europe/Rome"));
      if($end_date <= $now){
        $this->model->id_auction = $auction['id_auction'];
        $this->model->id_seller = $auction['id_seller'];
        $this->model->closeAuction();
        $this->model->switchCredit();
      }
    }
  }

  public function getCredit(){
    $this->model->id_buyer = $_SESSION['userdata']['id_user'];
    $avaCredit=$this->model->getAvailableCredit();
    $credit = $avaCredit['credit'];
    return  $avaCredit['available_credit'] == NULL ? $credit : $credit - $avaCredit['available_credit'];
  }


}
