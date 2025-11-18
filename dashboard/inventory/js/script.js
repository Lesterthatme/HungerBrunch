document.querySelector("#close-edit").onclick = () => {
  document.querySelector(".edit-form").style.display = "none";
  // window.location.href = "add-products.php";
  location("add-products.php");
};

document.querySelector("#update-edit").onclick = () => {
  document.querySelector(".edit-form").style.display = "none";
  // window.location.href = "add-products.php";
  location("add-products.php");
};

// document.querySelector("#close").onclick = () => {
//   document.querySelector("#search-form").classList.remove("active");
// };
