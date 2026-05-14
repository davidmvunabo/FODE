


const itemsPerPage = 10;
const container = document.getElementById('container');
const pagination = document.getElementById('pagination');
const totalItems = container.childElementCount;
const totalPages = Math.ceil(totalItems / itemsPerPage);

function showPage(page) {
  const start = (page - 1) * itemsPerPage;
  const end = start + itemsPerPage;

  for (let i = 0; i < totalItems; i++) {
    container.children[i].style.display = i >= start && i < end ? 'flex' : 'none';
  }
}

function createPagination() {
  for (let i = 1; i <= totalPages; i++) {
    const pageLink = document.createElement('a');
    pageLink.style.marginLeft="10px";

    pageLink.style.padding="10px";
    pageLink.href = 'javascript:void(0)';
    pageLink.textContent = i;
    pageLink.addEventListener('click', () => {
      showPage(i);
      setActivePage(i);
    });

    pagination.appendChild(pageLink);
  }
}

function setActivePage(page) {
  const links = pagination.getElementsByTagName('a');
  for (let i = 0; i < links.length; i++) {
    links[i].classList.toggle('active', parseInt(links[i].textContent) === page);
  }
}

showPage(1);
createPagination();


