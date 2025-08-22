<?php
defined('APP') or die();
//Modifica il nome del componente (Courses)
require_once "models/ModelSeller.php";

//Modifica il nome della classe
class ControllerSeller
{
  public $view;
  public $model;

  public function __construct()
  {
    $this->view = 'Seller'; //Inserisci il nome del componente
    $this->model = new ModelSeller(); //Modifica il nome del costruttore
  }

  //Visualizza la view richiamandola assieme al template
  //Può accettare dei messaggi per la msgbox
  public function display($msg = null, $status = null){
    include("views/template.php");
  }


  public function seller(){
    $this->model->id_user = $_SESSION['userdata']['id_user'];
    $this->model->becomeSeller();
    $_SESSION['userdata']['role'] = "seller";
    $_SESSION['msg'] = "You are now a seller";
    $_SESSION['status'] = "success";
    header("Location: ?option=home");
  }
}