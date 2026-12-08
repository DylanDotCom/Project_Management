function addToSave(checkbox) {
   console.log("Cartoon ID:", checkbox.value);
    console.log("Checked:", checkbox.checked);
const formData = new FormData();
     formData.append("cartoon_id", checkbox.value);
     formData.append("saved", checkbox.checked ? "1" : "0");
    fetch("../saveFunction.php", {
        method: "POST",
        body: formData

})
  .then(response => {
    return response.text();
  })
  .then(data => {
    console.log("PHP response:", data);
     document.getElementById("saveResponse").textContent = data;

    }) 
    .catch(error => console.error("Error fetching image data:", error));

  }
