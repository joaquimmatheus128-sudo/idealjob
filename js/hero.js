const imagemHero = document.querySelector(".imagemHero");
const comparacaoHero = imagemHero.querySelector(".comparacao-hero");
const legendaHero = imagemHero.querySelector(".legenda-comparacao-hero");

function acompanharCursor(event) {
  if (event.pointerType === "touch") return;

  const area = imagemHero.getBoundingClientRect();
  const distancia = 14;
  const cursorX = event.clientX - area.left;
  const cursorY = event.clientY - area.top;
  const limiteX = area.width - legendaHero.offsetWidth - distancia;
  const abaixo = cursorY + distancia;
  const acima = cursorY - legendaHero.offsetHeight - distancia;
  const x = Math.min(cursorX + distancia, limiteX);
  const y = abaixo + legendaHero.offsetHeight <= area.height - distancia ? abaixo : acima;

  imagemHero.style.setProperty("--legenda-x", x + "px");
  imagemHero.style.setProperty("--legenda-y", y + "px");
  imagemHero.classList.add("com-cursor");
  
}

comparacaoHero.addEventListener("pointerenter", acompanharCursor);
comparacaoHero.addEventListener("pointermove", acompanharCursor);
comparacaoHero.addEventListener("pointerleave", () => {
  imagemHero.classList.remove("com-cursor");
});
comparacaoHero.addEventListener("click", () => {
  const revelada = comparacaoHero.getAttribute("aria-pressed") === "true";
  comparacaoHero.setAttribute("aria-pressed", String(!revelada));
});
