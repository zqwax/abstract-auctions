<?php
defined('APP') or die();
//Modifica il nome del componente (Courses)
require_once "models/ModelAuction.php";

//Modifica il nome della classe
class ControllerAuction
{
  public $view;
  public $model;

  public function __construct()
  {
    $this->view = 'Auction'; //Inserisci il nome del componente    
    $this->model = new ModelAuction(); //Modifica il nome del costruttore    
  }

  //Visualizza la view richiamandola assieme al template
  //Può accettare dei messaggi per la msgbox
  public function display($msg = null, $status = null)
  {
    //variabili di input e output per la view
    $this->model->id_auction = $_REQUEST['id'];
    $auctionData = $this->model->auction_info()[0];
    $table = $this->print();
    $auction_img = $this->getImg();
    $isLogged = isset($_SESSION['userdata']);
    include("views/template.php");
  }

  public function createOffer()
  {
    $this->model->id_auction = $_POST['id'];
    $this->model->offerAmount = $_POST['offerAmount'];
    $this->model->user_id = $_SESSION['userdata']['id_user'];
    $available_credit = $this->model->getAvailableCredit();
    $credit = $available_credit['credit'];
    $available_credit = $available_credit['available_credit'];
    if ($available_credit == NULL) $available_credit = $credit;
    else $available_credit = $credit - $available_credit;
    if ($this->model->offerAmount <= $available_credit) {
      $lastOfferData = $this->model->lastOfferData();
      if ($lastOfferData['offer'] == NULL){
        $lastOffer = $lastOfferData['price_base'];
      } else {
        $lastOffer = $lastOfferData['offer'];
      }
      if ($lastOffer < $this->model->offerAmount) {
        $this->model->insertOffer();
        $now = new DateTime("now", new DateTimeZone("Europe/Rome"));
        $endDate = new DateTime($this->model->getEndDate()["end_date"], new DateTimeZone("Europe/Rome"));
        if ($endDate->getTimestamp() - $now->getTimestamp() < 300){
          $this->model->updateEndDate(date_format($now->add(new DateInterval("PT5M")), "Y-m-d H:i:s"));
        }
        $this->model->user_id = $lastOfferData['id_buyer'];
        if ($this->model->user_id != NULL) {
          if ($this->model->user_id != $_SESSION['userdata']['id_user']) {
            require_once 'lib/mail.php';
            sendMail($this->model->getEmailById(), "Re-bid in an auction", getHtmlOffer($this->model->id_auction));
          }
        }
        $this->display("Bid successfully placed");
      } else {
        $this->display("The bid is not valid", "error");
      }
    } else {
      $this->display("Insufficient credit", "error");
    }
  }

  //Stampa una tabella
  public function print()
  {

    $pt = new prinTable($this->model->auction_info());
    return $pt->page();
  }

  public function getImg()
  {
    $pt = new prinTable($this->model->auction_img());
    return $pt->img();
  }
}
