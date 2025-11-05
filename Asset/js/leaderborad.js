fetch('backend/leaderboard.php')
  .then(res => res.json())
  .then(users => {
    const table = document.getElementById('leaderboard');
    table.innerHTML = users.map((u, i) =>
      `<tr><td>${i+1}</td><td>${u.name}</td><td>${u.eco_points}</td></tr>`
    ).join('');
  });
