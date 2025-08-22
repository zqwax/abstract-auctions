<?php
defined('APP') or die();
//Modifica il nome del componente (Courses)
require_once "models/ModelRegister.php";

//Modifica il nome della classe
class ControllerRegister
{
  public $view;
  public $model;

  public function __construct()
  {
    $this->view = 'Register'; //Inserisci il nome del componente    
    $this->model = new ModelRegister(); //Modifica il nome del costruttore    
  }

  //Visualizza la view richiamandola assieme al template
  //Può accettare dei messaggi per la msgbox
  public function display($msg = null, $status = null)
  {
    //variabili di input e output per la view
    include("views/template.php");
  }
  //Stampa una tabella
  //public function print($status = "")
  //{
  //  $pt = new prinTable($this->model->dirAuctions($status));
  //  $pt->setKeys(['id_category','title','status','price_base','offer','path_img','end_date','seller']); //Modifica le chiavi
  //  return $pt->card();
  //}

  //Salva i dati dalle proprietà del modello al databade
  public function register(){
    $name = trim($_REQUEST['name'] ?? '');
    $surname = trim($_REQUEST['surname'] ?? '');
    $email = $_REQUEST['email'] ?? '';
    $passwordHash = password_hash($_REQUEST['password'] ?? '', PASSWORD_DEFAULT);
    $role = "buyer";
    $this->model->email = $email;
    if (!$this->model->CheckNotDuplicates()) { //Eventuale ricerca dei duplicati
      $this->display("Email already exists", "warning");
      return;
    }
    
    $this->model->name = $name;
    $this->model->surname = $surname;
    $this->model->passwordHash = $passwordHash;
    $this->model->role = $role;
    if(filter_var($email, FILTER_VALIDATE_EMAIL) == false){
      $this->display("The entered email does not exist, please try with a valid email", "warning");
      return;
    }
    if (!$this->model->registerUser()){
      $this->display("Unable to register, please try again later", "warning");
      return;
    }
    else{
      if(!$this->sendVerification($email)){
        $this->display("Unable to send the confirmation email at the moment", "warning");
        return;
      }
      $_SESSION['msg'] = "Verify your email before logging in";
      $_SESSION['status'] = "success";
      header("Location: index.php?option=Login&task=display");
    }
  }

  public function sendVerification($email){
    require_once 'lib/mail.php';
    return sendMail($email, "Registration finalization", getHtmlRegistration($email));
  }

}
