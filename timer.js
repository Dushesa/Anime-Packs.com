let showTimer = document.getElementById("showTimer");
let showSkip = document.getElementById("showSkip");
let count = 6;
let counter = setInterval("timer()",1500);
		
function timer() {
			
	count = count - 1;
			
	if (count <= 0) {

		clearInterval(counter);
		showClose();
		return;
				
	}
			
	showTimer.innerHTML = "Please wait " + count + " seconds...";
			
}
		
function showClose() {
		
	showTimer.style.display = "none";
	showSkip.style.display = "block";

}