/**
 * FAQ Accordion Functionality
 * Gluecksrad Deluxe - gauditz.com
 */
(() => {
  const faq = document.getElementById("faq");
  if(!faq) return;

  const items = Array.from(faq.querySelectorAll(".faqItem"));

  function closeAll(except){
    items.forEach(it=>{
      if(it === except) return;
      it.classList.remove("open");
      const q = it.querySelector(".faqQ");
      const ic = it.querySelector(".faqIcon");
      if(q) q.setAttribute("aria-expanded", "false");
      if(ic) ic.textContent = "+";
    });
  }

  items.forEach(it=>{
    const q = it.querySelector(".faqQ");
    const a = it.querySelector(".faqA");
    const ic = it.querySelector(".faqIcon");
    if(!q || !a || !ic) return;
    q.setAttribute("aria-expanded", "false");
    if(a.id) q.setAttribute("aria-controls", a.id);

    q.addEventListener("click", ()=>{
      const isOpen = it.classList.contains("open");
      if(isOpen){
        it.classList.remove("open");
        q.setAttribute("aria-expanded", "false");
        ic.textContent = "+";
      }else{
        closeAll(it);
        it.classList.add("open");
        q.setAttribute("aria-expanded", "true");
        ic.textContent = "–";
      }
    });
  });
})();
