<?php defined('APP') or die("Accesso negato"); ?>


<!-- TITLE -->
<div class="h1 text-center mb-4">Auctions</div>

<!-- SEARCH BAR & FILTER TOGGLE -->
<div class="p-3 d-flex gap-2 justify-content-between align-items-center">
  <input type="text" class="form-control rounded-pill" name="search" placeholder="Search Auction" id="search_value" required style="flex-grow: 1;">

  <!-- Pulsante Search più grande -->
  <button type="submit" class="btn btn-primary rounded-pill btn-lg py-2" id="search" style="width: auto;">Search</button>

  <!-- Pulsante Filters più grande -->
  <button id="filter-toggle" class="btn bg-dark text-white rounded-pill btn-lg py-2" style="width: auto;">
    Filters
  </button>
</div>

<!-- RIGHT: FILTERS (Initially Hidden) -->
<div id="filter-container" class="col-12 mt-4 d-none">
  <div class="bg-light p-4 rounded shadow">
    <div class="d-flex justify-content-between">
      <h5 class="mb-3">Filters</h5>
      <!-- Pulsante Clear allineato a destra e più grande -->
      <button class="btn btn-dark btn-lg ms-auto" onclick="clearFilters()">Clear</button>
    </div>
    <div class="d-flex flex-wrap bd-highlight row row-cols-xl-4 row-cols-lg-3 row-cols-md-2 row-cols-1">
    
      <!-- Categoria -->
      <div>
        <label for="category" class="form-label">Category</label>
        <select id="category" name="category" class="form-select">
          <option value="">All the categories</option>
          <? foreach ($all_categories as $category): ?>
            <option value="<?= $category['name'] ?>"><?= $category['name'] ?></option>
          <? endforeach; ?>
        </select>
      </div>
    
      <!-- Prezzo minimo -->
      <div>
        <label for="minPrice" class="form-label">Min price (€)</label>
        <input type="number" id="minPrice" name="minPrice" class="form-control" />
      </div>
    
      <!-- Prezzo massimo -->
      <div>
        <label for="maxPrice" class="form-label">Max price (€)</label>
        <input type="number" id="maxPrice" name="maxPrice" class="form-control" />
      </div>

      <!-- Pulsante Applica allineato a destra e più grande-->
      <div class="d-flex justify-content-end mt-3">
        <button type="submit" onclick="applyFilters()" class="btn btn-primary btn-lg">Apply</button>
      </div>

    </div>
  </div>
</div>

<!-- MAIN CONTAINER: TWO COLUMNS -->
<div class="container mt-4">
  <div class="row">

    <!-- LEFT: AUCTIONS -->
    <div class="col-12">
      <div class="d-flex flex-wrap bd-highlight row row-cols-xl-4 row-cols-lg-3 row-cols-md-2 row-cols-1" id="box">
        <?= $open_auctions; ?>
      </div>
    </div>

  </div>
</div>



<!-- SCRIPT DI RICERCA -->
<script>
  // Toggle Filter visibility when clicking on the hamburger icon
  document.getElementById('filter-toggle').addEventListener('click', function() {
    const filterContainer = document.getElementById('filter-container');
    filterContainer.classList.toggle('d-none');
  });

  // Funzione per il pulsante di ricerca
  document.getElementById('search').addEventListener('click', function(event) {
    event.preventDefault(); // Evita ricaricamento pagina
    const cards = document.getElementsByClassName('col mt-4 carte');
    const search_value = document.getElementById('search_value').value.toLowerCase();
    let all_empty = true;

    for (let card of cards) {
      const title = card.querySelector('.card-title').innerText.toLowerCase();
      if (title.includes(search_value)) {
        card.style.display = 'block';
        all_empty = false;
      } else {
        card.style.display = 'none';
      }
    }
    if (all_empty) {
      document.getElementById('box').innerHTML += "<div class='h3 text-center text-muted w-100'>Nessuna asta trovata</div>";
    }
  });

  function clearFilters() {
    document.getElementById('minPrice').value = "";
    document.getElementById('maxPrice').value = "";
    document.getElementById('category').value = "";
    applyFilters()
  }

  // Funzione per applicare i filtri
  function applyFilters() {
    category = document.getElementById('category').value || "";
    minPrice = parseFloat(document.getElementById('minPrice').value) || 0;
    maxPrice = parseFloat(document.getElementById('maxPrice').value) || Infinity;

    cards = document.getElementsByClassName('col mt-4 carte');
    let anyVisible = false;

    for (let card of cards) {
      cardCategory = card.querySelector('.card-category').innerText;
      cardPrice = card.querySelector('.card-price').innerText
      if (cardPrice === "No offer yet") cardPrice = parseFloat(card.querySelector('.card-base-price').innerText.split("€ - ")[0])
      else cardPrice = parseFloat(cardPrice)
      matchesCategory = category === "" || category === cardCategory;
      matchesPrice = cardPrice >= minPrice && cardPrice <= maxPrice;

      if (matchesCategory && matchesPrice) {
        card.style.display = 'block';
        anyVisible = true;
      } else {
        card.style.display = 'none';
      }
    }

    const box = document.getElementById('box');
    const noResult = document.getElementById('no-auction-message');

    if (!anyVisible) {
      if (!noResult) {
        const message = document.createElement('div');
        message.id = 'no-auction-message';
        message.className = 'h3 text-center text-muted w-100';
        message.innerText = 'Nessuna asta trovata';
        box.appendChild(message);
      }
    } else {
      if (noResult) noResult.remove();
    }
  }

  // Applica anche quando cambi i campi (senza cliccare "cerca")
  document.querySelectorAll('#auctionFilter input, #auctionFilter select').forEach(el => {
    el.addEventListener('change', applyFilters);
  });
</script>