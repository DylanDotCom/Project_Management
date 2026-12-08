$(document).ready(function() {

	$("#FetchShow").on("click", function(){
		$("#ShowData").empty();
		//$("#ShowData").addClass("Styled");

		$.get("https://api.sampleapis.com/cartoons/cartoons2D", function(data){
     	   console.log(data);
	  	      var Title = data[0].title;
	  	      var Year = data[0].year;
	  	      var Creator = data[0].creator;
	  	      var Rating = data[0].rating;
	  	      var Genre = data[0].genre;
              var Runtime = data[0].runtime_in_minutes;
              var Episodes = data[0].episodes;
              var Image = data[0].image;

	 	    $("#ShowData").append().html("<img src=" + Image + ">" +
			     " \n <h2>" + Title + " </h2>" +
			"\n<h3>Year: " + Year + "</h3> \n <h4>Creator: " + Creator + "</h4> \n <h4>Rating: " + Rating + 
            "</h4> \n <h4>Genre: " + Genre + "</h4> \n <h4>Runtime: " + Runtime + "</h4> \n <h4>Episodes: " + 
            Episodes + "</h4>"
	  	   );
   	    });
 	 });
    

	 
}); 

//Search Page Code
var searchTimer = null;
var searchCounter = 0;

function showHint(text) {
    var out = document.getElementById("txtHint");
    text = text.trim();

    if (text.length === 0) {
        out.innerHTML = "";
        return;
    }

    // wait until the person pauses typing so we don't send a request per keystroke
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function () {
        var myRequest = ++searchCounter;

        fetch("getSearch.php?q=" + encodeURIComponent(text))
            .then(function (response) {
                if (!response.ok) throw new Error("HTTP error: " + response.status);
                return response.text();
            })
            .then(function (html) {
                // ignore slow answers from older searches
                if (myRequest === searchCounter) out.innerHTML = html;
            })
            .catch(function (error) {
                console.error("Search error:", error);
                out.innerHTML = "<p>Error loading results.</p>";
            });
    }, 250);
}
     //Image selecting for avatar
let showModalImages = () => {
   let modal = document.getElementById("image_modal");
   modal.style.display = "block"; 
   document.getElementById("backdrop").style.display = "block";

   modal_header = 
   '<img src="db_images/avatar.jpg" alt="tst avatar" width="100px"><br>CHOOSE AVATAR' + 
   '<span class="close cursor" onclick="closeImageModal()">&times;</span><br><div class="modal-content">';

   modal_content = '<div class="image_grid" id="imageGrid"></div>';
   modal.innerHTML = modal_header + modal_content;
   const imageGrid = document.getElementById("imageGrid");

   
//Fetch images from a php script
fetch("getImages.php")
  .then(response => response.json())
  .then(data => {
    console.log("SCRIPT.JS HAS LOADED");
    data.forEach((image, index) => {
        const imageDiv = document.createElement("div");
        const img = document.createElement("img");
        img.src = "db_images/" + image;

        img.onclick = function() {
            console.log("SCRIPT.JS HAS LOADED");
            fetch("set_avatar_cookie.php?avatar=" + encodeURIComponent(image))
            .then(response => response.text())
            .then(data => {
                document.getElementById("avatarimage").innerHTML = data;
            })
            .catch(error => console.error("Error: ", error));
        };
    imageDiv.appendChild(img);
    imageGrid.appendChild(imageDiv);    

    });
  })
  .catch(error => console.error("Error fetching image data:", error));

}

let closeImageModal = () => {
   let modal = document.getElementById("image_modal");
   modal.style.display = "none"; 
   document.getElementById("backdrop").style.display = "none";

}




  //Changing colour theme with cookie
  let showColourSettings = () => {
    document.getElementById("colour_settings_modal").style.display = "block";
    document.getElementById("backdrop").style.display = "block";

  }

  let closeColourSettings = () => {
    document.getElementById("colour_settings_modal").style.display = "none";
    document.getElementById("backdrop").style.display = "none";
  }

