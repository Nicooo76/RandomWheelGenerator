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
      const a = it.querySelector(".faqA");
      const ic = it.querySelector(".faqIcon");
      if(a) a.style.display = "none";
      if(ic) ic.textContent = "+";
    });
  }

  items.forEach(it=>{
    const q = it.querySelector(".faqQ");
    const a = it.querySelector(".faqA");
    const ic = it.querySelector(".faqIcon");
    if(!q || !a || !ic) return;

    q.addEventListener("click", ()=>{
      const open = a.style.display !== "none" && a.style.display !== "";
      if(open){
        a.style.display = "none";
        ic.textContent = "+";
      }else{
        closeAll(it);
        a.style.display = "block";
        ic.textContent = "–";
      }
    });
  });
})();
