<?php
defined('APP') or die();
//Modifica il nome del componente (Courses)
require_once "models/ModelCreateAuction.php";

//Modifica il nome della classe
class ControllerCreateAuction
{
  public $view;
  public $model;

  public function __construct()
  {
    $this->view = 'CreateAuction'; //Inserisci il nome del componente    
    $this->model = new ModelCreateAuction(); //Modifica il nome del costruttore    
  }

  //Visualizza la view richiamandola assieme al template
  //Può accettare dei messaggi per la msgbox
  public function display($msg = null, $status = null)
  {
    $categories = $this->model->getCategories();
    include("views/template.php");
  }

  public function create()
  {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $price_base = floatval(trim($_POST['price_base']) ?? 0);
    $end_date = $_POST['end_date'] ?? '';
    $id_seller = $_SESSION['userdata']['id_user'] ?? '';
    $name_category =  $_POST['name_category'] ?? '';
    $name_img = basename($_FILES['name_img']['name']) ?? '';
    $status = 'open';
    $start_date = date("Y-m-d H:i:s");
    $price_base = $_POST['price_base'] ?? '';
    if ($this->checkBasePrice($price_base)) {
      $this->model->name_category = $name_category;
      
      if ($this->model->getId_CategoryByName()["id_category"] != NULL){
        $this->model->title = $title;
        $this->model->description = $description;
        $this->model->price_base = $price_base;
        $this->model->end_date = $end_date;
        $this->model->id_seller = $id_seller;
        $this->model->id_category = $this->model->getId_CategoryByName()["id_category"];
        $this->model->path_img = "img/".$name_img;
        $this->model->status = $status;
        $this->model->start_date =$start_date;
        if (!$this->model->store()) {
          $_SESSION['msg'] = "Unable to create the auction, please try again later";
          $_SESSION['status'] = "warning";
          $this->display();
          return;
        } else {
          move_uploaded_file($_FILES['name_img']['tmp_name'], "img/".$name_img);
          $_SESSION['msg'] = "Auction successfully created.";
          $_SESSION['status'] = "success";
          header("location: ?option=home");
          return;
        }
      } else {
        $this->display("Invalid category", "warning");
        return;
      }
    } else {
      $this->display("The auction end date must be at least 7 days after the start date, and the base price must be over €1", "warning");
      return;
    }
  }
  
  public function checkBasePrice($base_price)
  {
    if (floatval($base_price) > 0) return true;
    else return false;
  }

}
