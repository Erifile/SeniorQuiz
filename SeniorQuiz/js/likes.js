const likes = document.querySelectorAll(".favourite");
// const heartSolid = document.querySelector(".heartSolid");
// const heartRegular = document.querySelector(".heartRegular");
// const hearts = document.querySelectorAll(".heart");
//console.log(hearts);
// let heartsRegular = d.querySelectorAll(".heartRegular");
              
              

//               heartsRegular.forEach(h => {
//                 if (h.classList.contains("heartRegular"))
//                 {
//                   h.classList.remove("heartRegular");
//                 }
//                 h.classList.add("heartSolid");
//               });
likes.forEach(btn =>
    {
      btn.addEventListener("click", (e) => 
        {
          e.preventDefault();

          // привязываем id теста через атрибут data-id у кнопки (по идее можно и к popup, там тот же data-id)
        const testId = btn.getAttribute('data-id');


   // Обработка лайка в реальном времени через AJAX (асинхронность)
        const formData = new FormData();
        formData.append('test_id', testId); // test_id - просто ключ, чтобы обратиться к нему через php-обработчик.
            
        fetch('php/like_handler.php', { // в пути была проблема..??
        method: 'POST',
        body: formData
        })

        .then(response => response.text()) // превращает ответ like.handler (echo) в текст
        .then(data => { // ответ в виде текста
          if (data === "added")
            {
              if (btn.classList.contains("heartRegular"))
              {
                btn.classList.remove("heartRegular");
              }
              btn.classList.add("heartSolid");             
              btn.dataset.like = 'true';   
            }
          if (data === "removed")
              {
              if (btn.classList.contains("heartSolid"))
              {
                btn.classList.remove("heartSolid");
              }
              btn.classList.add("heartRegular");             
              btn.dataset.like = 'false';
              // Проверка на страничку Личного кабинета для мнгновенного пропадания карточки теста
              if (document.querySelector('.profile-container')) btn.closest('.TestCard').remove();
              }
          if (data === "auth_error")
            {
              alert("Чтобы добавить тест в избранное, необходимо авторизоваться.");
            }
          if (data === "db_error")
            {
              alert("Кто-то сломал подключение к базе данных.");
            }
        });
   //

    })});