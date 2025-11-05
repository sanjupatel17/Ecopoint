function registerUser() {
  const formData = new FormData();
  formData.append('name', document.getElementById('name').value);
  formData.append('email', document.getElementById('email').value);
  formData.append('password', document.getElementById('password').value);

  fetch('backend/register.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => alert(data.message || data.error));
}
