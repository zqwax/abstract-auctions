<?php
defined('APP') or die();
//Modifica il nome del componente (Courses)
require_once "models/ModelLogin.php";

//Modifica il nome della classe
class ControllerLogin
{
  public $view;
  public $model;

  public function __construct()
  {
    $this->view = 'Login'; //Inserisci il nome del componente    
    $this->model = new ModelLogin(); //Modifica il nome del costruttore    
  }

  //Visualizza la view richiamandola assieme al template
  //Può accettare dei messaggi per la msgbox
  public function display($msg = null, $status = null)
  {
    if(isset($_REQUEST['redirect'])){
      foreach($_REQUEST as $key=>$value){
        if($key != "task" && $key != "option" && $key != "PHPSESSID"){
          $_SESSION[$key] = $value;
        }
      }
    }
    include("views/template.php");
  }


  //Esegue il login
  public function login(){
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    if (empty($email) || empty($password)) {
      $this->display("Username o password non assegnati", "warning");
      return false;
    }
    $this->model->email = $email;
    if (!password_verify($password, $this->model->getPassword())){
      $this->display("Incorrect username or password", "warning");
      return false;
    }
    if (!$this->model->CheckVerified()) {
      $this->display("User not verified yet, please check your email inbox", "warning");
      return false;
    }
    $_SESSION['userdata'] = $this->model->getUserData();
    $_SESSION['msg'] = "Login done";
    $_SESSION['status'] = "success";
    $option = "home";
    if(isset($_SESSION['redirect'])){
      $option = $_SESSION["redirect"];
      $id = $_SESSION["id"];
      unset($_SESSION["redirect"]);
      unset($_SESSION["id"]);
      header("Location: ?option=$option&id=$id");
    } else {
      header("Location: ?option=$option");
    }
    return true;
  }

  public function logout(){
    unset($_SESSION['userdata']);
    $this->display();
  }

  public function verify(){
    $email = $_REQUEST['email'] ?? '';
    if (empty($email)) {
      $this->display("Verification error", "warning");
      return;
    }
    $this->model->email = $email;
    if (!$this->model->verifyUser()){
      $this->display("Unable to verify at the moment, please try again later", "warning");
    }
    else
      $this->display("Registration completed successfully");
  }
}
