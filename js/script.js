var countDownDate = new Date("Sep 23, 2025 00:00:00").getTime();
var x = setInterval(function () {
  var counter = document.querySelector("#countdown");
  var now = new Date().getTime();
  var distance = countDownDate - now;
  var days = Math.floor(distance / (1000 * 60 * 60 * 24));
  var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  var seconds = Math.floor((distance % (1000 * 60)) / 1000);
  counter.innerHTML =
    days + "d " + hours + "h " + minutes + "m " + seconds + "s ";
  if (distance < 0) {
    clearInterval(x);
    counter.innerHTML = "EXPIRED";
  }
}, 1000);

// choosing winner

const win = document.querySelector("#winner");

const myModal = new bootstrap.Modal(document.getElementById("modal"), {
  keyboard: false,
});

win.addEventListener("click", function () {
  setTimeout(() => {
    myModal.show();
  }, 1500);
});
