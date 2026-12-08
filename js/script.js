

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
let showModalImages = () => {
   let modal = document.getElementById("image_modal");
   modal.style.display = "block"; 
   document.getElementById("backdrop").style.display = "block";

//    modal_header = 
//    '<img src="db_images/avatar.jpg" alt="tst avatar" width="100px"><br>CHOOSE AVATAR' + 
//    '<span class="close cursor" onclick="closeImageModal()">&times;</span><br><div class="modal-content">';

//    modal_content = '<div class="image_grid" id="imageGrid"></div>';
//    modal.innerHTML = modal_header + modal_content;
//    const imageGrid = document.getElementById("imageGrid");

modal.innerHTML = '<h2 class="modal-title">Choose Your Avatar</h2>' + 
                '<span class="close cursor" onclick="closeImageModal()">&times;</span><br>'+
                '<div class="modal-content">'+
                    '<div class="image_grid" id="imageGrid"></div></div>';
    const imageGrid = document.getElementById("imageGrid");

   
//Fetch images from a php script
fetch("getImages.php")
  .then(response => response.json())
  .then(data => {
    // console.log("SCRIPT.JS HAS LOADED");
    // data.forEach((image, index) => {
    //     const imageDiv = document.createElement("div");
    //     const img = document.createElement("img");
    //     img.src = "db_images/" + image;
        if(data.length === 0){
            imageGrid.innerHTML = "<p> No avatars found. </p>";
            return;
        }
        data.forEach(image => {
            const img = document.createElement("img");
            img.src = "img/avatars/" + image;
            img.alt = image;


        img.onclick = () => {
            fetch("set_avatar.php?avatar=" + encodeURIComponent(image))
                .then(response => {
                    if (!response.ok) throw new Error("Could not save the avatar");
                    return response.text();
                })
                .then(html => {
                    document.getElementById("avatarimage").innerHTML = html;
                    closeImageModal();
                })
                .catch(error => console.error("Error:",error));
        // img.onclick = function() {
        //     console.log("SCRIPT.JS HAS LOADED");
        //     fetch("set_avatar_cookie.php?avatar=" + encodeURIComponent(image))
        //     .then(response => response.text())
        //     .then(data => {
        //         document.getElementById("avatarimage").innerHTML = data;
        //     })
        //     .catch(error => console.error("Error: ", error));
        };
    imageGrid.appendChild(img);
    // imageGrid.appendChild(imageDiv);    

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
