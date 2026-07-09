  <h1 class="auth__title">Регистрация</h1>

  <form class="form" action="register" method="post">


      <div class="form__inputs">
          <div class="custom-input">
              <label for="user_name" class="custom-input__label">Имя</label>
              <input type="text" name="user_name" id="user_name" class="custom-input__field" placeholder="Ваше имя">
          </div>

          <div class="custom-input">
              <label for="email" class="custom-input__label">Почта</label>
              <input type="email" name="email" id="email" class="custom-input__field" placeholder="Ваша почта">
          </div>

          <div class="custom-input">
              <label for="pass" class="custom-input__label">Пароль</label>
              <input type="password" name="pass" id="pass" class="custom-input__field" placeholder="Ваш пароль">
          </div>

      </div>

      <p class="form__text">Есть аккаунт? <a href="/auth/signin">Войти</a></p>

      <button type="submit" class="btn btn--block">Регистрация</button>
  </form>