let score = 0; // счет верных ответов
const allBtns = document.querySelectorAll("button");
const results = document.querySelector(".results");
const allQuestions = document.querySelectorAll(".questionCard");
let totalQuestions = document.querySelectorAll('.questionCard').length;
const nextQBtns = document.querySelectorAll(".nextQBtn");
const main = document.querySelector("main");
const qWrap = document.querySelector(".questions");


allQuestions[0].style.display = "flex";

let qBlock = 0;

//отключение кнопок некст вопроса
nextQBtns.forEach(nextBtn => {
{
    nextBtn.disabled = true;
}});




document.addEventListener('click', function(e) {

    // Проверяем, что нажали именно на кнопку ответа
    const btn = e.target.closest('.answer-btn');
    if (!btn) return;
    e.preventDefault(); // Защита от перезагрузки страницы
    checkAnswer(btn);

    
}); // конец document.eventListener


function showResults()
{



    // меняем местами результаты и отвеченные вопросы
    main.insertBefore(results, qWrap);
    allQuestions.forEach(block =>
        {
            block.style.display = 'flex';
        })

    // удаление кнопок Вперёд
    nextQBtns.forEach(btnn => {
        btnn.remove();
    });


    // Получаем test_id прямо из адресной строки (из $_GET['id'])
    const urlParams = new URLSearchParams(window.location.search);
    const testId = urlParams.get('id');

    let finalData = new FormData();
    finalData.append('test_id', testId);
    finalData.append('score', score); // Передаем балл

    fetch('php/final_result.php', {
        method: 'POST',
        body: finalData
    })
    .then(response => response.json()) // ждем JSON от сервера
    .then(result => {
        console.log("Ответs сервера:", result);
        // Выводим результат в блок .results
        // (result.title) - обращение к ключу в json/
        results.innerHTML = `
                <h2>Ваш результат: ${score} из ${totalQuestions}</h2>
                <h3>${result.title}</h3> 
                <p>${result.message}</p>
        `;
    });
}




function checkAnswer(btn)
{
    // итерация блоков вопросов
    qBlock++

    const ansId = btn.dataset.id;

    //console.log(ansId);
    //const explBox = document.getElementById(`expl-${qId}`);

    
    let formData = new FormData(); // преобр в formData и отправляем его же в body,
    // чтобы в массиве $_POST id перенесся.

    formData.append('answer_id', ansId);
    // Отправляем запрос на сервер
    fetch('php/answer_check.php', {
        method: 'POST',
        body: formData // то, что принимает php-обработчик
    })
    .then(response => response.text())
    .then(data => {
        data = data.trim(); // data - пойманный ответ от php-обработчика 
       // console.log("Ответ сервера:", data); 
        if (data == "correct")
        {
            score++;
            btn.classList.add("correct");
        }
        if (data == "incorrect")
        {
            btn.classList.add("incorrect");
        }

        //не добавил получается. можно сломать тест по идее, просто убрав disabled у кнопок Вперед. 
        // извините, я устал

        // if (data == "undefined")
        //     {
        //     alert("Пожалуйста, выберите вариант ответа для продолжения.")
        //     }

        
        let answersDiv = btn.closest('.answers'); // контейнер вопросов с 3-мя div answerCard
        //console.log(answersDiv);

        let answerCards = answersDiv.querySelectorAll('.answerCard');
        
        // сначала находим родителя
        let currentAnswer = btn.closest('.answerCard');
        //console.log(currentAnswer);
        // внутри родителя ищем блок объяснялки
        currentExplanation = currentAnswer.querySelector('.explanation');
        currentExplanation.style.display = "flex";
        nextQBtns[qBlock - 1].disabled = false;

        answerCards.forEach(ans =>  // перебираем NodeList .. т.к. div-ов ответов 3 на каждый вопрос
            {
               ans.querySelectorAll("button").forEach(b => b.disabled = true); 
            })

        let answeredQuestions = document.querySelectorAll(".answerCard button:disabled").length / 3;
         
        // показывать ли результаты


        // if (answeredQuestions == totalQuestions) {
        //     showResults();
        // } else {
        //     results.textContent = ""; 
        // }

        })

}

nextQBtns.forEach(nextBtn => {
    nextBtn.addEventListener('click', function ()
        {
            if (qBlock == totalQuestions)
            {
                console.log("Все вопросы отвечены");
                showResults();
            }
        else
            {
            // скрываем текущий и показываем некст вопрос
            allQuestions[qBlock - 1].style.display = "none";
            allQuestions[qBlock].style.display = "flex";
            }
        })
    
});
