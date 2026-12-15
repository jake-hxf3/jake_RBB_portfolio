(() => {
console.log("JS file connected");
const menuBtn = document.querySelector("#menu-btn");
const mainNav = document.querySelector("#main-nav");
const navLink = document.querySelector("#navlink-con");
const navInst = document.querySelector("#nav-inst");

const errors = document.querySelectorAll("p.error");
const inputs = document.querySelectorAll("input");

const liTemp = document.querySelector("#showcase-template");
const gallery = document.querySelector("#sites-gallery");

// backup
const projInfo = [
    {
        title: 'Squeezit Street Juice',
        desc: 'See my design process expressed in this branding & layout project. Despite never having been a fan of street drinks, I conquered this final term task without any help from AI.',
        img: 'images/squeezit-proj-poster.jpg'
    },
    {
        title: 'Pirate Music Mixer',
        desc: 'This project is the pinnacle of my JavaScript skills. See how I transform my knack for logic into an app full of catchy sounds',
        img: 'images/pirate-music-mixer.png'
    },

];

async function loadData() {
    try {
      const responseProjs = await fetch("https//api.jsonbin.io/v3/b/6b17661375de94618d4ab9cf");
      projs = await responseProjs.json();

        if (!responseProjs.ok) {
            throw new Error(`Response status: ${response.status}`);
        }

        console.log(projs.record);
        loadProjInfo(projs.record);

    } catch(error) {
        console.log(error);
        loadProjInfo(projInfo);
    }
}

loadData();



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



function loadProjInfo(record) {
    if(!liTemp) return;
    if(!Array.isArray(record) || record.length == 0) return;
    record.forEach((proj) => {
        const clone = liTemp.content.cloneNode(true);
        const title = clone.querySelector('.fig-title');
        title.textContent = proj.title;

        const desc = clone.querySelector('.fig-desc');
        desc.textContent = proj.desc;

        const img = clone.querySelector('.fig-img img');
        img.src = proj.img;        

        gallery.appendChild(clone);
    }); 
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