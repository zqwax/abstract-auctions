<?php
defined('APP') or die("Accesso negato");
?>

<!-- TITLE -->
<!-- INPUT FORM TASK: CREATE AUCTION-->
<div class="container">
  <form action="?option=createAuction&task=create" method="post" id="form" class="p-3 d-flex gap-4 flex-column bd-highlight " enctype="multipart/form-data">
    <div class="row my-5">
      <div id="drop-zone" class='col-md-6 d-flex justify-content-center align-items-center shadow rounded-2'>
        <img id="img-drop" src="" alt="" class="img-fluid rounded shadow-lg">
        <p id="drop-text">Drop file or click to upload</p>
        <input type="file" id="imageInput" name="name_img" hidden required>
        <div id="img_message" class="text-danger fw-bold text-center mt-3 d-none">
        </div>

      </div>
      <div class="col-md-6">
        <!-- SUBMIT: title, price_base, description, end_date -->
        <input type="text" class="form-control flex-grow-1 rounded-pill m-3" name="title" placeholder="Product Name" required>
        <input type="number" class="form-control flex-grow-1 rounded-pill m-3" name="price_base" placeholder="Base price"  step="0.01" required>
        <textarea class="form-control flex-grow-1 m-3" name="description" cols="30" rows="4" placeholder="description" required></textarea>
        <input type="text" class="form-control flex-grow-1 rounded-pill m-3" name="end_date" id="end_date" placeholder="end date" required>
        <p id="date_message"></p>
        <input class="form-select flex-grow-1 rounded-pill m-3" type="text" list="categories" name="name_category" placeholder="Category">
        <datalist id="categories" name="name_category">
          <?php
          foreach ($categories as $category): ?>
            <option name="<?= $category['id_category'] ?>" value="<?= $category['name'] ?>"></option>
          <?php endforeach; ?>
        </datalist>
        <button type="submit" class="btn btn-primary flex-grow-1 rounded-pill m-3 col-12">Create</button>
      </div>        
    </div>
  </form>
</div>




<script>

document.getElementById('imageInput').addEventListener('change', function(event) {
  const file = event.target.files[0];
  const message = document.getElementById('img_message');
  const img = document.getElementById('img-drop');
  const dropText = document.getElementById('drop-text');
  const dropZone = document.getElementById('drop-zone');

  if (file) {
    const fileExtension = file.name.split('.').pop().toLowerCase();
    const validExtensions = ['jpeg', 'png', 'jpg'];

    if (!validExtensions.includes(fileExtension)) {
      // Estensione non valida: mostra errore, nasconde immagine e testo
      message.textContent = "Error: The image must have a .jpeg or .png extension";
      message.classList.remove('d-none');
      img.style.display = "none";
      dropText.style.display = "none";
      event.target.value = ""; // resetta il file scelto
    } else {
      // Estensione valida: mostra anteprima, nasconde testo, nasconde errore
      message.classList.add('d-none');
      message.textContent = "";
      const reader = new FileReader();
      reader.readAsDataURL(file);
      reader.onloadend = function () {
        img.src = reader.result;
        img.style.display = "block";
        dropText.style.display = "none";
      }
    }
  }
});


  document.getElementById('end_date').addEventListener('change', function(event) {
    const msg = document.getElementById('date_message');
    const end_date = event.target.valueAsNumber;
    const now = new Date().getTime();
    if (end_date> now + 7 * 24 * 60 * 60 * 1000) {
      msg.textContent = "The auction end date is valid";
      msg.style.color = 'green';
    } else {"The auction end date must be at least 7 days after the start date";
      msg.style.color = 'red';
      // blocca il submit del form
      event.preventDefault()
    }
  });

  document.getElementById('end_date').addEventListener('mouseenter', function(event){
    input = document.getElementById('end_date');
    input.setAttribute('type', 'datetime-local');
  });

  document.getElementById('end_date').addEventListener('mouseleave', function(event) {
    const input = document.getElementById('end_date');
    setTimeout(()=>{
      if (input.value == "") {  
      input.setAttribute('type', 'text');
      }
    },10000); // Aspetta 5 secondi prima di cambiare il tipo
  });


  //DRAG AND DROP IMG
  const dropZone = document.getElementById('drop-zone');
  const inputElement = document.getElementById('imageInput');
  const img = document.getElementById('img-drop');
  let p = document.getElementById("drop-text");
  
  dropZone.addEventListener('click', () => inputElement.click());
  dropZone.addEventListener('dragover', (e) => {
      e.preventDefault();
  });
  dropZone.addEventListener('drop', (e) => {
      e.preventDefault();
      img.style = "display:block;";
      let file = e.dataTransfer.files[0];

      const reader = new FileReader();
      reader.readAsDataURL(file);
      reader.onloadend = function () {
          e.preventDefault()
          p.style = 'display: none';
          let src = this.result;
          img.src = src;
          img.alt = file.name
          
          const dataTransfer = new DataTransfer();
          dataTransfer.items.add(file);
          inputElement.files = dataTransfer.files;
      }
  });
</script>