<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="robots" content="noindex, nofollow">
  <title>Document</title>
  <link rel="icon" href="img/favicon/favicon.ico">
  <link rel="apple-touch-icon" sizes="180x180" href="img/favicon/apple-touch-icon-180x180.png">
  <link rel="stylesheet" href="css/style.min.css">
</head>
<body>
  <div class="container">
		<button class="button button--open">Открыть</button>
  </div>
	<div class="modal modal--form hidden">
		<div class="modal__wrapper">
			<div class="modal__close">
				<div class="modal__close-inlay"></div>
			</div>
			<div class="modal__main">
				<div class="modal__bars">
					<p class="modal__bar modal__bar--1">Только <b class="modal__date">до 05.02</b></p>
					<p class="modal__bar modal__bar--2">Осталось <b>7 мест</b></p>
				</div>
				<h2 class="modal__title">Получите <b>бесплатную консультацию врача</b> и подробный план лечения!</h2>
				<ul class="modal__list">
					<li>Врач бесплатно проведет исследование и осмотр;</li>
					<li>Соберет анамнез, чтобы оценить состояние вашего здоровья;</li>
					<li>Бесплатно составит план лечения под ваш клинический случай и бюджет.</li>
				</ul>
				<form action="" class="modal__form" id="amoForm">
					<div class="modal__form-wrapper modal__form-wrapper--1">
						<label for="tel">Введите ваш номер телефона, чтобы записаться на бесплатный приём:</label>
						<input class="modal__tel" type="tel" name="tel" id="tel" maxlength="20" minlength="18" placeholder="+7 (000) 000-00-00" autocomplete="off" required>
						<input value="Марков Антон" type="hidden" name="name" id="name">
					</div>
					<button class="modal__button button" type="submit">Получить консультацию бесплатно</button>
					<div class="modal__form-wrapper modal__form-wrapper--2">
            <input type="checkbox" name="check" id="check" autocomplete="off" checked required>
					  <label for="check" class="modal__label">Я подтверждаю согласие на обработку <a href="#">персональных данных</a></label>
					</div>
					
				</form>
			</div>
			<div class="modal__add">
				<div class="modal__add-info">
					<img src="img/frame.svg" alt="" class="img-responsive">
					<h3>Хачатрян Артур Мамиконович</h3>
					<p>Заведущий хирургическим отделением «Династии врачей», Хирург-имплантолог</p>
				</div>
				<div class="modal__add-img">
					<img src="img/doc.jpg" alt="Доктор" class="img-responsive">
				</div>
			</div>
			
		</div>
	</div>
	<div class="modal modal--thanks hidden">
		<div class="modal__wrapper">
		  <h2 class="modal-form__title question-form__title">Спасибо!</h2>
		</div>
	</div>
	<div class="overlay hidden"></div>
	<script src="js/main.js"></script>

</body>
</html>