// animation des titres au scroll//

const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) { //si l'élément est visible //
      entry.target.classList.add('title--animation'); //on ajoute la classe //
      return;
    }

    entry.target.classList.remove('title--animation'); // si l'élément n'est plus visible, on retire la classe //

  });
});
const titles = document.querySelectorAll('.title-origin'); //on sélectionne tous les éléments possédant la classe title-origin //

titles.forEach((element) => observer.observe(element)); //on boucle sur chaque élément pour l'observer //

// animation des nuages au scroll //
const bigCloud = document.querySelector('.place-big-cloud');
const littleCloud = document.querySelector('.place-little-cloud');
const placeSection = document.querySelector('#place');

window.addEventListener('scroll', () => {
  const scrollY = window.scrollY;
  const sectionTop = placeSection.offsetTop;

  let progress = scrollY - sectionTop; // Distance scrollée depuis le début de la section

  if (progress < 0) progress = 0;

  const maxMove = 300; // Limite max de déplacement
  const translateX = Math.min(progress * 0.2, maxMove);

  bigCloud.style.transform = `translateX(-${translateX}px)`;
  littleCloud.style.transform = `translateX(-${translateX}px)`;
});

// menu dynamisé //
const menuLinks = document.querySelectorAll('#topnav_responsive_menu a');
const menu = document.getElementById("topnav_responsive_menu");
const icon = document.getElementById("topnav_hamburger_icon");

function showResponsiveMenu() {
  menu.classList.toggle("open");
  icon.classList.toggle("open");
}

menuLinks.forEach(link => {
  link.addEventListener('click', () => {
    menu.classList.remove('open');
    icon.classList.remove('open');
  });
});



