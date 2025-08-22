<?php defined('APP') or die("Accesso negato");
  $end_date= new DateTime($auctionData['end_date'], new DateTimeZone("Europe/Rome"));
?>


<script>
  var scadenza = <?php echo $end_date->getTimestamp(); ?>;

  // Funzione per aggiornare il countdown ogni secondo
  function aggiornaCountdown() {
      var adesso = new Date().getTime() / 1000; // Ottieni il tempo attuale in secondi
      var tempoRestante = scadenza - adesso; // Calcola la differenza in secondi

      // Calcola giorni, ore, minuti e secondi
      var giorni = Math.floor(tempoRestante / (60 * 60 * 24));
      var ore = Math.floor((tempoRestante % (60 * 60 * 24)) / (60 * 60));
      var minuti = Math.floor((tempoRestante % (60 * 60)) / 60);
      var secondi = Math.floor(tempoRestante % 60);

      document.querySelector(".days").innerHTML = giorni;
      document.querySelector(".hours").innerHTML = ore;
      document.querySelector(".minutes").innerHTML = minuti;
      document.querySelector(".seconds").innerHTML = secondi;

      // Se il timer è scaduto, mostra un messaggio
      if (tempoRestante <= 0) {
          clearInterval(intervallo);
          location.reload();
      }
  }

  // Aggiorna il countdown ogni secondo
  var intervallo = setInterval(aggiornaCountdown, 1000);

</script>

<div class="container">
  <div class="row my-5">
    <?= $auction_img ?>
    <div class="col-md-6">
      <?= $table ?>
    <!-- Make an Offer Box -->
    <?php if($auctionData['status'] == "closed"): ?>
      <h3>Oops, the auction is already finished</h3>
    <?php else: ?>
      <?php if(!$isLogged): ?>
        <form action="?option=login&task=display&redirect=auction&id=<?=$this->model->id_auction?>" method="POST">
          <div class="mb-3">
            <h4 class="">Log-in to place a bid</h4>
          </div>
          <button type="submit" class="btn btn-warning w-100 shadow-lg">Sign-in</button>
        </form>
      <?php else: ?>
        <form action="?option=auction&task=createOffer" method="POST">
          <div class="mb-3">
            <label for="offerAmount" class="form-label">Place a bid:</label>
            <input type="number" class="form-control border-primary shadow-sm" id="offerAmount" name="offerAmount" step="0.01" value="<?= $auctionData['offer']?>" required>
          </div>
          <button type="submit" class="btn btn-warning w-100 shadow-lg" value ="<?=$this->model->id_auction?>" name="id">Submit bid</button>
        </form>
      <?php endif;?>
      <div class="mt-5">
        <h2 class="text-center">The auction will end in</h2>
        <div class="row m-2 justify-content-center align-items-center">
          <div class="bg-dark text-white p-1 rounded-2 shadow col m-1">
            <div class="text-center text-light">DAYS</div>
            <div class="days text-center fs-2"></div>
          </div>
          <div class="bg-dark text-white p-1 rounded-2 shadow col m-1">
            <div class="text-center text-light">HOUR</div>
            <div class="hours text-center fs-2"></div>
          </div>
          <div class="bg-dark text-white p-1 rounded-2 shadow col m-1">
            <div class="text-center text-light">MIN</div>
            <div class="minutes text-center fs-2"></div>
          </div>
          <div class="bg-dark text-white p-1 rounded-2 shadow col m-1">
            <div class="text-center text-light">SEC</div>
            <div class="seconds text-center fs-2"></div>
          </div>
        </div>
      </div>
      <script>aggiornaCountdown()</script>
    <?php endif; ?>
    </div>
  </div>
</div>
