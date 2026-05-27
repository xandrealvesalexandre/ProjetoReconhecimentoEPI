function goTo(page) {
  document.getElementById('homePage').classList.add('hidden');
  document.getElementById('relatoriosPage').classList.add('hidden');
  document.getElementById('solicitacoesPage').classList.add('hidden');


  document.getElementById('backBtn').classList.remove('hidden');


  if (page === 'relatorios') {
    document.getElementById('relatoriosPage').classList.remove('hidden');
  }


  if (page === 'solicitacoes') {
    document.getElementById('solicitacoesPage').classList.remove('hidden');
  }
}


function goHome() {
  document.getElementById('homePage').classList.remove('hidden');
  document.getElementById('relatoriosPage').classList.add('hidden');
  document.getElementById('solicitacoesPage').classList.add('hidden');


  document.getElementById('backBtn').classList.add('hidden');
}


function logout() {
  alert('Você saiu da sua conta');
  window.location.href = "index.html";
}


/* DADOS */
const relatorios = [
  { foto: '<img src=\"img/user1.jpg\" class=\"foto\">', nome: 'Lucas', estado: 'Seguro', epis: 'Capacete', hora: '10:00' },
  { foto: '<img src=\"img/user2.jpg\" class=\"foto\">', nome: 'Maria', estado: 'Alerta', epis: 'Luva', hora: '11:00' }
];


const solicitacoes = [
  { nome: 'Carlos', epi: 'Bota', data: '20/04 14:00' },
  { nome: 'Ana', epi: 'Óculos', data: '20/04 15:00' }
];


const relTable = document.getElementById('relatoriosTable');


relatorios.forEach(r => {
  relTable.innerHTML += `
    <tr>
      <td>${r.foto}</td>
      <td>${r.nome}</td>
      <td>${r.estado}</td>
      <td>${r.epis}</td>
      <td>${r.hora}</td>
    </tr>
  `;
});


const solTable = document.getElementById('solicitacoesTable');


solicitacoes.forEach(s => {
  solTable.innerHTML += `
    <tr>
      <td>${s.nome}</td>
      <td>${s.epi}</td>
      <td>${s.data}</td>
    </tr>
  `;
});
