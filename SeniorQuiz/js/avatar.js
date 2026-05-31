        const avatarContainer = document.getElementById('avatarContainer');
        const avatarInput = document.getElementById('avatarInput');
        
        // Функция для установки изображения в аватар
        function setAvatarImage(imageUrl) {
            // Очищаем контейнер
            avatarContainer.innerHTML = '';
            
            // Создаем элемент img
            const img = document.createElement('img');
            img.src = imageUrl;
            img.alt = 'Аватар пользователя';
            
            // Добавляем изображение в контейнер
            avatarContainer.appendChild(img);
        }
        
        // Обработчик загрузки файла
        avatarInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            
            if (file) {
                // Проверяем, что это изображение
                if (!file.type.startsWith('image/')) {
                    alert('Пожалуйста, выберите файл изображения');
                    return;
                }
                
                // Проверяем размер файла (максимум 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Файл слишком большой. Максимальный размер: 5MB');
                    return;
                }
                
                // Создаем URL для загруженного изображения
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    setAvatarImage(e.target.result);
                    
                    // Опционально: сохраняем фото в localStorage, чтобы оно не исчезало после обновления страницы
                    localStorage.setItem('avatarImage', e.target.result);
                };
                
                reader.onerror = function() {
                    alert('Ошибка при чтении файла');
                };
                
                reader.readAsDataURL(file);
            }
        });
        
        // Загрузка сохраненного аватара из localStorage при загрузке страницы
        const savedAvatar = localStorage.getItem('avatarImage');
        if (savedAvatar) {
            setAvatarImage(savedAvatar);
        }
        
        // Клик по аватару также открывает диалог выбора файла
        avatarContainer.addEventListener('click', function() {
            avatarInput.click();
        });
        
        // Предотвращаем всплытие события для кнопки, чтобы не было двойного вызова
        const uploadBtn = document.querySelector('.upload-btn');
        uploadBtn.addEventListener('click', function(e) {
            e.stopPropagation();
        });