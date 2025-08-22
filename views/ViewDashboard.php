<?php defined('APP') or die("Accesso negato"); ?>

<div class="container mt-5">
  <div class="row my-5 align-items-stretch">
    <div class='col-md-6 d-flex justify-content-center align-items-center'>
      <!-- User Information Card -->
      <div class="card shadow border-0 rounded-3 h-100">
        <div class="card-header bg-dark text-white text-center">
          <h2 class="card-title">User  Information</h2>
        </div>
        <div class="card-body">
          <div class="row">
            <div class='col-md-12'>
              <div class="m-4">
                <div class="row">
                  <div class='col-3'>
                    <div class="shadow-sm rounded-3 mb-4 p-3 bg-light">
                      <img src="./lib/upscaled-2x-icons8-user-96.png" alt="User Image" class="img-brand rounded-circle" style="width: 5vw; height: 5vw;">
                    </div>
                  </div>
                  <div class="col-9">
                    <div class="shadow-sm rounded-3 mb-4 p-3 bg-light">
                      <h5>Email</h5>
                      <p class="text-muted"><?= $_SESSION['userdata']['email']?></p>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="shadow-sm rounded-3 mb-4 p-3 bg-light">
                      <h5>Name</h5>
                      <p class="text-muted"><?= $_SESSION['userdata']['name']?></p>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="shadow-sm rounded-3 mb-4 p-3 bg-light">
                      <h5>Surname</h5>
                      <p class="text-muted"><?= $_SESSION['userdata']['surname']?></p>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="shadow-sm rounded-3 mb-4 p-3 bg-light">
                      <h5>Creation Date</h5>
                      <p class="text-muted"><?= $_SESSION['userdata']['creation_date']?></p>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="shadow-sm rounded-3 mb-4 p-3 bg-light">
                      <h5>Role</h5>
                      <p class="text-muted"><?= $_SESSION['userdata']['role']?></p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class='col-md-6 d-flex justify-content-center align-items-center'>
      <div class="card shadow border-0 rounded-3 col-12 h-100">
        <div class="card-header bg-dark text-white text-center">
          <h2 class="card-title">Credit</h2>
        </div>
        <div class="card-body">
          <div class="text-center mb-4">
            <h2 class="display-4 text-dark"><?= $credit ?></h2>
            <p class="text-muted">Total</p>
          </div>

          <div class="shadow-sm rounded-3 row mb-4 p-3 bg-light col-10 m-auto">
            <div class="col-6">
              <h5 class="text-center">Locked Credit</h5>
              <p class="text-center"><?= $credit - $available_credit ?></p>
            </div>
            <div class="col-6">
              <h5 class="text-center">Available Credit</h5>
              <p class="text-center"><?= $available_credit ?></p>
            </div>
          </div>

          <form action="?option=dashboard&task=updateCredit" method="post" id="form_credit">
            <h2 class="text-center">Recharge Credit</h2>
            <div class="row justify-content-center">
              <input type="number" class="btn btn-light col-11 m-2 value-button" value="" min="1" placeholder="personalized value (€)">
              <button type="button" class="btn btn-primary col-2 m-1 value-button" value="10">10€</button>
              <button type="button" class="btn btn-light col-2 m-1 value-button" value="25">25€</button>
              <button type="button" class="btn btn-light col-2 m-1 value-button" value="50">50€</button>
              <button type="button" class="btn btn-light col-2 m-1 value-button" value="100">100€</button>
              <button type="button" class="btn btn-light col-2 m-1 value-button" value="500">500€</button>
            </div>
            <input type="number" id="credit-input" name="recharge" hidden>
            <button type="submit" class="btn btn-primary w-100 mt-4">Confirm</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="row">
  <div class="card shadow border-0 p-0 rounded-3 h-100 col m-3">
    <div class="card-header bg-dark  text-white text-center">
      <h2 class="card-title">Active Offer</h2>
    </div>
    <div class="card-body justify-content-center align-items-center">
      <?php if(str_contains($my_offer, "<td>")): ?>
        <?= $my_offer ?>
      <?php else: ?>
          <h5 class="text-center">No active offer</h5>
      <?php endif; ?>
    </div>
  </div>
  <div class="card shadow border-0 p-0 rounded-3 h-100 col m-3">
    <div class="card-header bg-dark text-white text-center">
      <h2 class="card-title">Auctions Winned</h2>
    </div>
    <div class="card-body justify-content-center align-items-center">
      <?php if(str_contains($my_win, "<td>")): ?>
        <h4 class="text-danger text-center w-100">Your total outgo is: -<?=$my_total_win?>€</h4>
        <?= $my_win ?>
      <?php else: ?>
          <h5 class="text-center">You don't have already win an auction</h5>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php if($_SESSION['userdata']['role'] == "seller"): ?>
  <div class="row">
    <div class="card shadow border-0 p-0 rounded-3 h-100 col m-3">
      <div class="card-header bg-dark text-white text-center">
        <h2 class="card-title">Your Open Auctions</h2>
      </div>
      <div class="card-body justify-content-center align-items-center">
        <?php if(str_contains($my_auctions_open, "<td>")): ?>
          <?= $my_auctions_open ?>
        <?php else: ?>
          <h5 class="text-center">No opened auctions</h5>
        <?php endif; ?>
      </div>
    </div>
    <div class="card shadow border-0 p-0 rounded-3 h-100 col m-3">
      <div class="card-header bg-dark text-white text-center">
        <h2 class="card-title">Your Closed Auctions</h2>
      </div>
      <div class="card-body justify-content-center align-items-center">
        <?php if(str_contains($my_auctions_closed, "<td>")){
          echo "<h4 class=\"w-100 text-success text-center\">Your total gain is: +" . $my_gains . "€</h4>";
          echo $my_auctions_closed;
        } else {
          echo "<h5 class=\"text-center\">No closed auctions</h5>";
        } ?>
      </div>
    </div>
  </div>
  
<?php endif; ?>

<p class="small text-muted mb-0">
* All figures shown above do not include the site use fee which implements a deduction from the amount given by the buyer against the seller of 15% per individual auction. Therefore, the credit may be slightly different from the values given in the tables.
</p>


<script>
  // Seleziona tutti i pulsanti all'interno del form
  const valueButtons = document.querySelectorAll('.value-button');

  
  valueButtons.forEach(button => {
    button.addEventListener('click', function(event) {
      event.preventDefault(); 

      
      valueButtons.forEach(btn => {
        btn.classList.remove('btn-primary');  
        btn.classList.add('btn-light');       
      });

      
      this.classList.add('btn-primary');  
      this.classList.remove('btn-light'); 
    });
  });

  
  const form = document.getElementById('form_credit');
  form.addEventListener('submit', function(event) {
    const selectedButton = document.querySelector('.value-button.btn-primary'); 
    if (selectedButton) {
      document.getElementById('credit-input').value = selectedButton.value; 
      
    }
  });
</script>