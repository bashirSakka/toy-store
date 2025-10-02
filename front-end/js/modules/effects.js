export function navBtnEffect_Enter(nextBtn, prevBtn) {
  nextBtn.style.transform = "translateX(12px)";
  nextBtn.style.opacity = "1";

  prevBtn.style.transform = "translateX(-12px)";
  prevBtn.style.opacity = "1";
}
export function navBtnEffect_Leave(nextBtn, prevBtn) {
  nextBtn.style.transform = "translateX(30px)";
  nextBtn.style.opacity = "0";

  prevBtn.style.transform = "translateX(-30px)";
  prevBtn.style.opacity = "0";
}
// prevBtn.style["pointer-events"] = "none";
