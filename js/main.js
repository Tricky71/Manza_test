document.addEventListener("DOMContentLoaded", () => {

  const modal = document.querySelector('.modal');
  const modalThanks = document.querySelector('.modal--thanks');
  const over = document.querySelector('.overlay');
  const btn = document.querySelector('.button--open');
  const closeBtn = document.querySelector('.modal__close');
  const body = document.querySelector('body');
  const modalWrap = document.querySelector('.modal__wrapper');
  

  btn.addEventListener('click', () => {
      over.classList.remove('hidden');
      modal.classList.remove('hidden');
      body.style.overflow = 'hidden';
      
     

    });   

  over.addEventListener('click', (evt) => {
    let target = evt.target;
    const form = modal.querySelector('.modal__form');
    const modalThanks = document.querySelector('.modal--thanks');
    over.classList.add('hidden');
    modal.classList.add('hidden');
    modalThanks.classList.add('hidden');
    // modalThanks.classList.add('modal--hidden');
    body.style.overflow = 'auto';
    form.reset();
  });   

  closeBtn.addEventListener('click', (evt) => {
    let target = evt.target;
    const form = modal.querySelector('.modal__form');
    over.classList.add('hidden');
    modal.classList.add('hidden');
    // modalThanks.classList.add('modal--hidden');
    body.style.overflow = 'auto';
    form.reset();
  });  

   document.addEventListener('keyup', function(event) {
    if (event.key === 'Escape') {
      const form = modal.querySelector('.modal__form');
      over.classList.add('hidden');
      modal.classList.add('hidden');
      modalThanks.classList.add('hidden');
      body.style.overflow = 'auto';
      form.reset();
    }
  });

  //Валидация и маска в поле телефон
  [].forEach.call( document.querySelectorAll('.modal__tel'), function(input) {
    var keyCode;
    function mask(event) {
        event.keyCode && (keyCode = event.keyCode);
        var pos = this.selectionStart;
        if (pos < 3) event.preventDefault();
        var matrix = "+7 (___)-___-__-__",
            i = 0,
            def = matrix.replace(/\D/g, ""),
            val = this.value.replace(/\D/g, ""),
            new_value = matrix.replace(/[_\d]/g, function(a) {
                return i < val.length ? val.charAt(i++) || def.charAt(i) : a
            });
        i = new_value.indexOf("_");
        if (i != -1) {
            i < 5 && (i = 3);
            new_value = new_value.slice(0, i)
        }
        var reg = matrix.substr(0, this.value.length).replace(/_+/g,
            function(a) {
                return "\\d{1," + a.length + "}"
            }).replace(/[+()]/g, "\\$&");
        reg = new RegExp("^" + reg + "$");
        if (!reg.test(this.value) || this.value.length < 5 || keyCode > 47 && keyCode < 58) this.value = new_value;
        if (event.type == "blur" && this.value.length < 5)  this.value = ""
    }

    input.addEventListener("input", mask, false);
    input.addEventListener("focus", mask, false);
    input.addEventListener("blur", mask, false);
    input.addEventListener("keydown", mask, false)

  });


  /* Дата конца акции */
  var nowDate = new Date();
  /* До тех пор, пока (номер дня - 1) не делится нацело на 4, прибавляем 1 день к дате */
  var oneDay = 1*24*60*60*1000; // Один день в миллисекундах
  var period = 4*24*60*60*1000; // Период обновления акции в миллисекунды
  // Прежде чем двигать время, надо округлить до целых суток, иначе имеем бесконечный цикл
  // console.log(nowDate.getTime() % oneDay);
  nowDate.setTime(nowDate.getTime() - nowDate.getTime() % oneDay);
  while ((nowDate.getTime() % period) != 0) {
      nowDate.setTime(nowDate.getTime()+oneDay);
  }
  const actionDate = document.querySelector('.modal__date');
  actionDate.innerHTML = 'до '+nowDate.toLocaleString().slice(0, 5);


// Отправка из формы в .php
const form = document.querySelector('#amoForm');

form.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData(form);
    const response = await fetch('amo2.php', {
        method: 'POST',
        body: formData
    });
    
    const result = await response.json();
    console.log('Сделка создана:', result);
    modal.classList.add('hidden');
    modalThanks.classList.remove('hidden');
    setTimeout(() => {
      modalThanks.classList.add('hidden');
      over.classList.add('hidden');
      body.style.overflow = 'auto';
      form.reset();
    }, 3000);

    
});
  

  

  // const ammoForm = document.getElementById('amoForm');

  // console.log(ammoForm);

  // ammoForm.addEventListener('submit', function(e) {
  //   e.preventDefault();
  //   // over.classList.remove('hidden');
  //   // modal.classList.add('hidden');
  //   // modalThanks.classList.remove('hidden');
  //   // setTimeout(() => {
  //   //   modalThanks.classList.add('hidden');
  //   //   over.classList.add('hidden');
  //   //   body.style.overflow = 'auto';
  //   //   // form.reset();
  //   // }, 3000);
  //   // body.style.overflow = 'hidden';
  //   let formData = new FormData(this);
  //   console.log(formData);

    
    
  //   fetch('to_ammo.php', {
  //       method: 'POST',
  //       body: formData
  //   })
  //   .then(response => response.json())
  //   .then(data => console.log(data))
  //   .catch(error => console.error('Ошибка:', error));
  //   ammoForm.reset();
  // });

  // //  ammoForm.onsubmit = async (e) => {
  // //   e.preventDefault();

  // //   let response = await fetch('/article/formdata/post/user', {
  // //     method: 'POST',
  // //     body: new FormData(ammoForm)
  // //   });

  // //   let result = await response.json();

  // //   alert(result.message);
  // // };


})



