// <!-- -----------body-section1-script-------- -->
var tablinks = document.getElementsByClassName("tab-links");
var tabcontents = document.getElementsByClassName("tab-contents");

function opentab(tabname) {
  for (tablink of tablinks) {
    tablink.classList.remove("active-link");
  }
  for (tabcontent of tabcontents) {
    tabcontent.classList.remove("active-tab");
  }

  event.currentTarget.classList.add("active-link");
  document.getElementById(tabname).classList.add("active-tab");
}

// -------------for search functionality ------------
function search() {
  let e = document.getElementsByClassName("tab-contents");
  for (var i = 0; i < e.length; i++) {
    e[i].style.display = "block";
  }

  let filter = document.getElementById("find").value.toUpperCase();
  let item = document.querySelectorAll(".Menu");
  let l = document.getElementsByTagName("h2");

  for (var i = 0; i <= l.length; i++) {
    let a = item[i].getElementsByTagName("h2")[0];
    let value = a.innerHTML || a.innerText || a.textContent;

    if (value.toUpperCase().indexOf(filter) > -1) {
      item[i].style.display = "";
    } else {
      item[i].style.display = "none";
    }
  }
}

//sa unorder list na 4

function opentabs() {
  let e = document.getElementsByClassName("tab-contents");
  for (var i = 0; i < e.length; i++) {
    e[i].style.display = "";
  }

  for (tabcontent of tabcontents) {
    tabcontent.classList.remove("active-tab");
  }
  const activelink = document.getElementsByClassName("tab-links");
  activelink[0].className += " active-link";
  console.log(activelink[0]);

  event.currentTarget.classList.add("active-tab");
  document.getElementById("pizza-tab").classList.add("active-tab");
}

function opentab2() {
  let e = document.getElementsByClassName("tab-contents");
  for (var i = 0; i < e.length; i++) {
    e[i].style.display = "";
  }
}

function opentabes() {
  let e = document.getElementsByClassName("tab-contents");
  for (var i = 0; i < e.length; i++) {
    e[i].style.display = "block";
  }

  for (tablink of tablinks) {
    tablink.classList.remove("active-link");
  }

  for (tabcontent of tabcontents) {
    tabcontent.classList.remove("active-tab");
  }

  event.currentTarget.classList.add("active-tab");
  document.getElementById("pizza-tab").classList.add("active-tab");
}

function alapanglaman() {
  document.getElementById("idniscroll").innerHTML = "Disabled";
}

//---------------sa pinindot nato na item------------
let nagcocount = 1;
let totalsum = 0;

function pinindot(value) {
  const element = document.getElementsByClassName("picture_na_pinindot");
  const element2 = document.getElementById("nakasaad2");
  const element3 = document.getElementById("nakasaad3");

  const hiddenval = document.getElementById("hidden1");
  const hiddenval2 = document.getElementById("hidden2");
  const hiddenval3 = document.getElementById("hidden3");
  const hiddenval4 = document.getElementById("hidden4");
  const hiddenval5 = document.getElementById("hidden5");
  switch (value) {
    case 1:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Pizza/Pizza1.png)";
      totalsum = 1;
      element2.innerHTML = "Margherita Pizza";
      element3.innerHTML = "Php " + 320 * nagcocount;
      hiddenval.setAttribute("value", "Margherita Pizza");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 320);
      hiddenval4.setAttribute("value", 320 * nagcocount);
      hiddenval5.setAttribute("value", 1);
      break;
    case 2:
      element[1].style.backgroundImage =
        "url(../Assets/Images/Pizza/Pizza2.png)";
      element2.innerHTML = "Mushroom Pizza";
      totalsum = 2;
      element3.innerHTML = "Php " + 340 * nagcocount;
      hiddenval.setAttribute("value", "Mushroom Pizza");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 340);
      hiddenval4.setAttribute("value", 340 * nagcocount);
      break;
    case 3:
      element[2].style.backgroundImage =
        "url(../Assets/Images/Pizza/Pizza3.png)";
      element2.innerHTML = "Italian Pizza";
      totalsum = 3;
      element3.innerHTML = "Php " + 390 * nagcocount;
      hiddenval.setAttribute("value", "Italian Pizza");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 390);
      hiddenval4.setAttribute("value", 390 * nagcocount);
      break;
    case 4:
      element[3].style.backgroundImage =
        "url(../Assets/Images/Pizza/Pizza4.png)";
      element2.innerHTML = "Sausage Sensation Pizza";
      totalsum = 4;
      element3.innerHTML = "Php " + 290 * nagcocount;
      hiddenval.setAttribute("value", "Sausage Sensation Pizza");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 290);
      hiddenval4.setAttribute("value", 290 * nagcocount);
      break;
    case 5:
      element[4].style.backgroundImage =
        "url(../Assets/Images/Pizza/Pizza5.png)";
      element2.innerHTML = "Mediterranean Delight Pizza";
      totalsum = 5;
      element3.innerHTML = "Php " + 360 * nagcocount;
      hiddenval.setAttribute("value", "Mediterranean Delight Pizza");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 360);
      hiddenval4.setAttribute("value", 360 * nagcocount);
      break;
    case 6:
      element[5].style.backgroundImage =
        "url(../Assets/Images/Pizza/Pizza6.png)";
      element2.innerHTML = "Fresh Garden Medley Pizza";
      totalsum = 6;
      element3.innerHTML = "Php " + 310 * nagcocount;
      hiddenval.setAttribute("value", "Fresh Garden Medley Pizza");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 310);
      hiddenval4.setAttribute("value", 310 * nagcocount);
      break;
    case 7:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Pizza/Pizza3.png)";
      break;
    case 8:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Pizza/Pizza3.png)";
      break;
    case 9:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Pizza/Pizza3.png)";
      break;
    case 10:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Other_Dishes/Chicken/chickenplain.avif)";
      element2.innerHTML = "Crispy Fried Chicken";
      totalsum = 10;
      element3.innerHTML = "Php " + 120 * nagcocount;
      hiddenval.setAttribute("value", "Crispy Fried Chicken");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 120);
      hiddenval4.setAttribute("value", 120 * nagcocount);
      hiddenval5.setAttribute("value", 2);
      break;
    case 11:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Other_Dishes/Chicken/crispychicken.jpg)";
      element2.innerHTML = "Chicken Nuggets";
      totalsum = 11;
      element3.innerHTML = "Php " + 100 * nagcocount;
      hiddenval.setAttribute("value", "Chicken Nuggets");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 100);
      hiddenval4.setAttribute("value", 100 * nagcocount);
      break;
    case 12:
      element[0].style.backgroundImage = "url(../Assets/Images/Other_Dishes/)";
      break;
    case 13:
      element[0].style.backgroundImage = "url(../Assets/Images/Other_Dishes/)";
      break;
    case 14:
      element[0].style.backgroundImage = "url(../Assets/Images/Other_Dishes/)";
      break;
    case 15:
      element[0].style.backgroundImage = "url(../Assets/Images/Other_Dishes/)";
      break;
    case 16:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Other_Dishes/Fries/PlainFries.jpg)";
      element2.innerHTML = "French Fries";
      totalsum = 16;
      element3.innerHTML = "Php " + 60 * nagcocount;
      hiddenval.setAttribute("value", "French Fries");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 60);
      hiddenval4.setAttribute("value", 60 * nagcocount);
      break;
    case 17:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Other_Dishes/Fries/Fries2.avif)";
      element2.innerHTML = "Original Flavor Fries";
      totalsum = 17;
      element3.innerHTML = "Php " + 50 * nagcocount;
      hiddenval.setAttribute("value", "Original Flavor Fries");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 50);
      hiddenval4.setAttribute("value", 50 * nagcocount);
      break;
    case 18:
      element[0].style.backgroundImage = "url(../Assets/Images/Other_Dishes/)";
      break;
    case 19:
      element[0].style.backgroundImage = "url(../Assets/Images/Other_Dishes/)";
      break;
    case 20:
      element[0].style.backgroundImage = "url(../Assets/Images/Other_Dishes/)";
      break;
    case 21:
      element[0].style.backgroundImage = "url(../Assets/Images/Other_Dishes/)";
      break;
    case 22:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Other_Dishes/Pasta/Carbonara.jpg)";
      element2.innerHTML = "Carbonara";
      totalsum = 22;
      element3.innerHTML = "Php " + 120 * nagcocount;
      hiddenval.setAttribute("value", "Carbonara");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 120);
      hiddenval4.setAttribute("value", 120 * nagcocount);
      break;
    case 23:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Other_Dishes/Pasta/Spaghetti.jpg)";
      element2.innerHTML = "Italian Spaghetti";
      totalsum = 23;
      element3.innerHTML = "Php " + 100 * nagcocount;
      hiddenval.setAttribute("value", "Italian Spaghetti");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 100);
      hiddenval4.setAttribute("value", 100 * nagcocount);
      break;
    case 24:
      element[0].style.backgroundImage = "url(../Assets/Images/Other_Dishes/)";
      break;
    case 25:
      element[0].style.backgroundImage = "url(../Assets/Images/Other_Dishes/)";
      break;
    case 26:
      element[0].style.backgroundImage = "url(../Assets/Images/Other_Dishes/)";
      break;
    case 27:
      element[0].style.backgroundImage = "url(../Assets/Images/Other_Dishes/)";
      break;
    case 28:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Drinks/Cokes.png)";
      element2.innerHTML = "Coke";
      totalsum = 28;
      element3.innerHTML = "Php " + 30 * nagcocount;
      hiddenval.setAttribute("value", "Coke");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 30);
      hiddenval4.setAttribute("value", 30 * nagcocount);
      break;
    case 29:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Drinks/CokeFloat.png)";
      element2.innerHTML = "Coke Float";
      totalsum = 29;
      element3.innerHTML = "Php " + 50 * nagcocount;
      hiddenval.setAttribute("value", "Coke Float");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 50);
      hiddenval4.setAttribute("value", 50 * nagcocount);

      break;
    case 30:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Drinks/OrangeJuice.png)";
      element2.innerHTML = "Orange Juice";
      totalsum = 30;
      element3.innerHTML = "Php " + 40 * nagcocount;
      hiddenval.setAttribute("value", "Orange Juice");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 40);
      hiddenval4.setAttribute("value", 40 * nagcocount);
      break;
    case 31:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Drinks/Waters.png)";
      element2.innerHTML = "Water";
      totalsum = 31;
      element3.innerHTML = "FREE";
      hiddenval.setAttribute("value", "Water");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 0);
      hiddenval4.setAttribute("value", 0 * nagcocount);
      break;
    case 32:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Drinks/icetea.png)";
      element2.innerHTML = "Ice Tea";
      totalsum = 32;
      element3.innerHTML = "Php " + 30 * nagcocount;
      hiddenval.setAttribute("value", "Ice Tea");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 30);
      hiddenval4.setAttribute("value", 30 * nagcocount);
      break;
    case 33:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Drinks/coffee.jpg)";
      element2.innerHTML = "Cold Coffee";
      totalsum = 33;
      element3.innerHTML = "Php " + 80 * nagcocount;
      hiddenval.setAttribute("value", "Cold Coffee");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 80);
      hiddenval4.setAttribute("value", 80 * nagcocount);
      break;
    case 34:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Addons/Mashedpotato.jpg)";
      element2.innerHTML = "Mashed Potato";
      totalsum = 34;
      element3.innerHTML = "Php " + 60 * nagcocount;
      hiddenval.setAttribute("value", "Mashed Potato");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 60);
      hiddenval4.setAttribute("value", 60 * nagcocount);
      break;
    case 35:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Addons/MushroomSoup.jpg)";
      element2.innerHTML = "Mushroom Soup";
      totalsum = 35;
      element3.innerHTML = "Php " + 80 * nagcocount;
      hiddenval.setAttribute("value", "Mushroom Soup");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 80);
      hiddenval4.setAttribute("value", 80 * nagcocount);
      break;
    case 36:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Addons/Salad.jpg)";
      element2.innerHTML = "Caesar Salad";
      totalsum = 36;
      element3.innerHTML = "Php " + 150 * nagcocount;
      hiddenval.setAttribute("value", "Caesar Salad");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 150);
      hiddenval4.setAttribute("value", 150 * nagcocount);
      break;
    case 37:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Addons/Rice.avif)";
      element2.innerHTML = "Plain Rice";
      totalsum = 37;
      element3.innerHTML = "Php " + 30 * nagcocount;
      hiddenval.setAttribute("value", "Plain Rice");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 30);
      hiddenval4.setAttribute("value", 30 * nagcocount);
      break;
    case 38:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Addons/bacon.jpg)";
      element2.innerHTML = "Bacon-Wrapped Dates";
      totalsum = 38;
      element3.innerHTML = "Php " + 100 * nagcocount;
      hiddenval.setAttribute("value", "Bacon-Wrapped Dates");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 100);
      hiddenval4.setAttribute("value", 100 * nagcocount);
      break;
    case 39:
      element[0].style.backgroundImage =
        "url(../Assets/Images/Addons/corn.jpg)";
      element2.innerHTML = "Chessy hot Corn";
      totalsum = 39;
      element3.innerHTML = "Php " + 125 * nagcocount;
      hiddenval.setAttribute("value", "Chessy hot Corn");
      hiddenval2.setAttribute("value", nagcocount);
      hiddenval3.setAttribute("value", 125);
      hiddenval4.setAttribute("value", 125 * nagcocount);
      break;
  }
}
const sec1 = document.getElementsByClassName("body-section2-upper-preview");
const sec2 = document.getElementsByClassName("body-section2-bottom");
const sec3 = document.getElementsByClassName("final-button");

// function valuewers(value) {
//   // ala pa to

//   var xhr = new XMLHttpRequest();
//   var url = "/Project/Project_Finals/Function/functionparasaLI.php?id=" + value;

//   xhr.onreadystatechange = statechange;
//   xhr.open("GET", url, true);
//   xhr.send(null);

// }

// function statechange() {
//   if (xhr.readyState == 4) {
//     document.getElementById("find").value = xhr.responseText;
//   }
// }
