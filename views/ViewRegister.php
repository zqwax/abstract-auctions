<?php defined('APP') or die("Accesso negato"); ?>
<!-- TITLE -->
<div class="h3 text-center">SIGN-UP</div>
<!-- INPUT FORM TASK: REGISTER-->

<div class="registration-form">
        <form action="?option=register&task=register" method="post" id="form" class="p-3 d-flex gap-4 flex-column shadow rounded-4">
            <div class="form-icon">
              <img src="./lib/upscaled-2x-icons8-user-96.png" alt="User Image" class="img-brand rounded-circle" style="width: 5vw; height: 5vw;">
            </div>
            <div class="form-group">
                <input type="text" class="form-control item m-0" name="name" placeholder="Name" required>
            </div>
            <div class="form-group">
                <input type="text" class="form-control item m-0" name="surname" placeholder="Surname" required>
            </div>
            <div class="form-group">
                <input type="email" class="form-control item m-0" name="email" placeholder="Email" required>
            </div>
            <div class="form-group position-relative">
                <input type="password" class="form-control item m-0 pe-5" name="password" id="password" placeholder="Password" required>
                <button type="button" class="position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent" onclick="togglePassword('password')" aria-label="Toggle password visibility">
                    <img src="https://api.iconify.design/heroicons:eye.svg" alt="show password" class="m-2" id="password-icon">
                </button>
            </div>
            <div class="form-group position-relative">
                <input type="password" class="form-control item m-0 pe-5" name="password_confirm" id="password_confirm" placeholder="Confirm Password" required>
                <button type="button" class="position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent" onclick="togglePassword('password_confirm')" aria-label="Toggle password visibility">
                    <img src="https://api.iconify.design/heroicons:eye.svg" alt="show password" class="m-2" id="password-icon">
                </button>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary flex-grow-1 rounded-pill col-12">Create Account</button>
            </div>
        </form>
    </div>

<script>
  const form = document.getElementById('form');

  form.addEventListener('submit', function(event){
    const password = document.getElementById('password').value;
    const password_confirm = document.getElementById('password_confirm').value;
    if(password != password_confirm){
      event.preventDefault();
      msgbox= document.getElementById('message_box');
      msgbox.innerHTML = "<div class='alert alert-danger' role='alert'>Passwords don't match</div>";
    }
  });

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
