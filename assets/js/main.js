
window.addEventListener("load", () => {
  gsap.to(".preloader", {
    y: "-100%",
    duration: 1,
    ease: "power4.inOut",
    delay: 0.5,
    onComplete: () => {
      document.getElementById("preloader").style.display = "none";
    }
  });
});

