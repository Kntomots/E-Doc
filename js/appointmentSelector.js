var currentlySelected = "0";

function hideCards(){
  var cards = document.getElementsByClassName(String(currentlySelected+"card"));
  for (let index = 0; index < cards.length; index++) {
    const element = cards[index];
    element.classList.remove("show");
  }
}

function showCards(){
  var cards = document.getElementsByClassName(String(currentlySelected+"card"));
  for (let index = 0; index < cards.length; index++) {
    const element = cards[index];
    element.classList.add("show");
  }
}

function setColor(btn) {
  var myBtn = document.getElementById(btn);
  if (myBtn.classList.contains("btn-primary")) {
    return;
  }
  hideCards();

  myBtn.classList.remove("btn-secondary");
  myBtn.classList.add("btn-primary");

  document.getElementById(currentlySelected).classList.remove("btn-primary");
  document.getElementById(currentlySelected).classList.add("btn-secondary");
  currentlySelected = btn;
  showCards();
}
