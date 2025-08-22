<?php
defined('APP') or die("Accesso negato"); 
?>
<!-- TITLE -->
<div class="h3 text-center">LOGIN</div>
<!-- INPUT FORM TASK: LOGIN-->
<div class="registration-form">
  <form action="?option=login&task=login" method="post" id="form" class="p-3 d-flex gap-4 flex-column shadow rounded-4">
    <!-- SUBMIT: name,surname,username,password -->
    <div class="form-group">
        <input type="email" class="form-control item m-0" name="email" placeholder="Email" required>
    </div>
    <div class="form-group position-relative">
        <input type="password" class="form-control item m-0 pe-5" name="password" id="password" placeholder="Password" required>
        <button type="button" class="position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent" onclick="togglePassword('password')" aria-label="Toggle password visibility">
            <img src="https://api.iconify.design/heroicons:eye.svg" alt="show password" class="m-2" id="password-icon">
        </button>
    </div>
    <button type="submit" class="btn btn-primary flex-grow-1 rounded-pill">Invia</button>
  </form>
</div>


<script>
  function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = input.nextElementSibling.querySelector('img');
    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
    input.setAttribute('type', type);
    
    // Update the icon based on password visibility
    if (type === 'text') {
        icon.src = "https://api.iconify.design/heroicons:eye-slash.svg";
        icon.alt = "hide password";
    } else {
        icon.src = "https://api.iconify.design/heroicons:eye.svg";
        icon.alt = "show password";
    }
  }
</script>