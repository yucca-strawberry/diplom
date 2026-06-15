document.getElementById('burger').addEventListener('click', function() {
    const menu = document.getElementById('menu');
    menu.classList.toggle('active'); 
});

document.querySelectorAll('.accordion-header').forEach(header => {
  header.addEventListener('click', () => {
    const item = header.parentElement;
    const content = item.querySelector('.accordion-content');
    const icon = header.querySelector('.toggle-icon');

    // Закрываем все другие
    document.querySelectorAll('.accordion-item').forEach(el => {
      if (el !== item) {
        el.classList.remove('active');
        el.querySelector('.accordion-content').style.maxHeight = '0';
        el.querySelector('.toggle-icon').textContent = '+';
      }
    });

    // Переключаем текущий
    if (item.classList.contains('active')) {
      item.classList.remove('active');
      content.style.maxHeight = '0';
      icon.textContent = '+';
    } else {
      item.classList.add('active');
      content.style.maxHeight = content.scrollHeight + 'px';
      icon.textContent = '−'; 
    }
  });
});