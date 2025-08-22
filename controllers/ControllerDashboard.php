<?php
defined('APP') or die();
//Modifica il nome del componente (Courses)
require_once "models/ModelDashboard.php";

//Modifica il nome della classe
class ControllerDashboard
{
  public $view;
  public $model;

  public function __construct()
  {
    $this->view = 'Dashboard'; //Inserisci il nome del componente
    $this->model = new ModelDashboard(); //Modifica il nome del costruttore
  }

  //Visualizza la view richiamandola assieme al template
  //Può accettare dei messaggi per la msgbox
  public function display($msg = null, $status = null){
    //variabili di input e output per la view
    $this->model->user_id= $_SESSION['userdata']['id_user'];
    $my_auctions_open= $this->my_auctions();
    $my_auctions_closed = $this->my_auctions("closed");
    $my_offer = $this->my_offers();
    $my_gains = $this->model->my_gains()['guadagno'] ?? 0;
    $my_total_win = $this->model->my_total_win()['costo'] ?? 0;
    $my_win = $this->my_win();
    $available_credit = $this->getAvailableCredit();
    $credit = $available_credit['credit'];
    $available_credit = $credit - $available_credit['credit_blocked'];
    include("views/template.php");
  }

  public function updateCredit(){
    $this->model->credit = $_POST['recharge'] ?? 0;
    if($this->model->credit > 999999999) $this->display("Cifra non valida", "danger");
    else {
      $this->model->user_id = $_SESSION['userdata']['id_user'];
      $this->model->updateCredit();
      $this->display("Ricarica effettuata");
    }
  }
  
  public function getAvailableCredit(){
    return $this->model->getAvailableCredit();
  }

  //Stampa una tabella
  public function my_auctions($status = "open"){
    if($status == "closed"){
      $pt = new prinTable($this->model->my_auctions_closed());
      $pt->setKeys(['Name', 'Category','End Date','Gain','Number of offers', 'Go to Auction']); //Modifica le chiavi
    } else {
      $pt = new prinTable($this->model->my_auctions_open());
      $pt->setKeys(['Name', 'Category','Base Price','Last offer','Number of Relaunches','End Date', 'Go to Auction']); //Modifica le chiavi
    }
    return $pt->auctionInfo();
  }

  public function my_win(){
    $pt = new prinTable($this->model->my_win());
    $pt->setKeys(['Name', 'Category', 'End date', "Price", "Go to Auction"]);
    return $pt->auctionInfo();
  }

  public function my_offers(){
    $pt = new prinTable($this->model->my_offers());
    $pt->setKeys(['Name', 'Category','End Date','Max Bid', 'Best Bidder?', 'Go to Auction']); //Modifica le chiavi
    return $pt->auctionInfo();
  }
}
