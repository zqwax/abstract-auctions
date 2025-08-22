<?php
defined('APP') or die();
//Modifica il nome del componente (Courses)
require_once "models/ModelCloseAuctionAPI.php";

//Modifica il nome della classe
class ControllerCloseAuctionAPI
{
  public $view;
  public $model;

  public function __construct()
  {
    $this->view = 'CloseAuctionAPI'; //Inserisci il nome del componente    
    $this->model = new ModelCloseAuctionAPI(); //Modifica il nome del costruttore    
  }

  function send($text, $code = 200){
    http_response_code($code);
    header("Content-Type: application/json");
    echo json_encode($text);
    exit;
  }

  public function checkEndDate(){
    $open_auctions = $this->model->dirAuctionsDate();
    if(!isset($open_auctions[0])) return;
    foreach($open_auctions as $auction){
      if(strtotime($auction['end_date']) < time()){
        $this->model->id_auction = $auction['id_auction'];
        $this->model->id_seller = $auction['id_seller'];
        $this->model->closeAuction();
        $this->model->switchCredit();
      }
    }
    $this->send("OK");

    //TODO: mettere il credito tolto dall'ultimo buyer e metterlo nel seller.
  }

  //Salva i dati dalle proprietà del modello al databade
  /*public function register()
  {
    $var = $_POST['var'] ?? '';
    if (empty($var)) {
      $this->display("Valore non assegnato", "warning");
      return;
    }
    if ($this->model->check()) { //Eventuale ricerca dei duplicati
      $this->display("Valore già presente", "warning");
      return;
    }
    //Assegnamento dei valori alle proprietà del modello
    $this->model->$var = $var; //modifica il nome del parametro e della proprietà (title)
    if (!$this->model->store())
      $this->display("Errore nella registrazione", "warning");
    else
      $this->display();
  }*/

  //Cancella il record corrispondente all'id
  // public function erase()
  // {
  //   $id = $_POST['id'] ?? '';
  //   if (empty($id)) {
  //     $this->display("Id non assegnato", "warning");
  //     return;
  //   }
  //   if (!$this->model->delete($id))
  //     $this->display("Errore nella cancellazione", "warning");
  //   else
  //     $this->display();
  // }

  //Carica i dati dal DB alle proprietà del modello
  // public function edit()
  // {    
  //   $id = $_POST['id'] ?? '';
  //   if (empty($id)) {
  //     $this->display("Id non assegnato", "warning");
  //     return;
  //   }
  //   $this->model->load($id);
  //   $this->display();
  // }



}
