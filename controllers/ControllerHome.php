<?php
defined('APP') or die();
//Modifica il nome del componente (Courses)
require_once "models/ModelHome.php";

//Modifica il nome della classe
class ControllerHome
{
  public $view;
  public $model;

  public function __construct()
  {
    $this->view = 'Home'; //Inserisci il nome del componente    
    $this->model = new ModelHome(); //Modifica il nome del costruttore
  }

  //Visualizza la view richiamandola assieme al template
  //Può accettare dei messaggi per la msgbox
  public function display($msg = null, $status = null)
  {
    //variabili di input e output per la view
    $open_auctions = $this->print();
    $closed_auctions = $this->print("closed");
    $all_auctions= $this->print("all");
    $all_categories= $this->model->getCategories();
    include("views/template.php");
  }
  //Stampa una tabella
  public function print($status = "")
  {
    $pt = new prinTable($this->model->dirAuctions($status));
    $pt->setKeys(['id_category','title','status','price_base','offer','path_img','end_date','seller']); //Modifica le chiavi
    return $pt->card();
  }

}
