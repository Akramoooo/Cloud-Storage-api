  <h1 class="auth__title">Авторизация</h1>

  <form class="form" action="login" method="post">

      <div class="form__inputs">
          <div class="custom-input">
              <label for="email" class="custom-input__label">Почта</label>
              <input type="email" name="email" id="email" class="custom-input__field" placeholder="Ваша почта">
          </div>

          <div class="custom-input">
              <label for="pass" class="custom-input__label">Пароль</label>
              <input type="password" name="pass" id="pass" class="custom-input__field" placeholder="Ваш пароль">
          </div>
      </div>

      <p class="form__text">Нет аккаунта? <a href="/auth/signup">Регистрация</a></p>

      <button type="submit" class="btn btn--block">Войти</button>
  </form>