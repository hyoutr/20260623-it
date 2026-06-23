document.addEventListener('DOMContentLoaded', () => {
  const buttons = document.querySelectorAll('.like-button');

  buttons.forEach((button) => {
    button.addEventListener('click', async () => {
      const postId = button.dataset.postId;
      const csrfToken = button.dataset.csrfToken;
      const countSpan = button.querySelector('.like-count');

      const formData = new FormData();
      formData.append('post_id', postId);
      formData.append('csrf_token', csrfToken);

      try {
        const response = await fetch('index.php?action=post_like', {
          method: 'POST',
          body: formData,
          credentials: 'same-origin'
        });

        const data = await response.json();

        if (!data.success) {
          alert(data.message || 'いいねに失敗しました。');
          return;
        }

        countSpan.textContent = data.count;

        if (data.liked) {
          button.classList.add('liked');
        } else {
          button.classList.remove('liked');
        }
      } catch (error) {
        alert('通信エラーが発生しました。');
      }
    });
  });
});
