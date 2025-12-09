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