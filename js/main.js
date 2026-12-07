(() => {
console.log("JS file connected");
const menuBtn = document.querySelector("#menu-btn");
const mainNav = document.querySelector("#main-nav");
const navLink = document.querySelector("#navlink-con");
const navInst = document.querySelector("#nav-inst");

const errors = document.querySelectorAll("p.error");
const inputs = document.querySelectorAll("input");

function toggleMobileMenu() {
    console.log("fired");
    navLink.classList.toggle("collapsible");
}

function toggleDesc() {
    if(mainNav.style.position==="fixed") {
        navInst.classList.remove("hidden");
    } else {
        navInst.classList.add("hidden");
    }
}

function removeErrorStyle(e) {
    e.currentTarget.placeholder = "";
}


if(errors) {
    errors.forEach((elem) => {
        const input = document.querySelector(`#${elem.id}+input`);
        input.placeholder = elem.textContent;
    });    
}

inputs.forEach((elem) => {
    elem.addEventListener("focus", removeErrorStyle);
});


//window.addEventListener("resize", toggleDesc);
//mainNav.addEventListener("click", toggleMobileMenu);
//menuBtn.addEventListener("click", toggleMobileMenu);
})();