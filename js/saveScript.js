function addToSave(checkbox) {
  const formData = new FormData();
  formData.append("cartoon_id", checkbox.value);
  formData.append("saved", checkbox.checked ? "1" : "0");

  const responseBox = document.getElementById("saveResponse");

  fetch("../saveFunction.php", {
    method: "POST",
    body: formData,
  })
  .then(response => {
    if(response.status === 401){
      checkbox.checked = false;
      responseBox.textContent = "Please log in to save cartoons";
      return;
    }
    if(!response.ok){
      throw new Error("Server error: " + response.status);
    }
    responseBox.textContent = checkbox.checked 
      ? "Cartoon added to your capsule:)"
      : "Cartoon removed from your capsule:(";
  })
  .catch(error => {
    console.error("Save error: ", error);
    checkbox.checked = !checkbox.checked;
    responseBox.textContent = "Something went wrong. Please try again!";
  })

  //  console.log("Cartoon ID:", checkbox.value);
//   console.log("Checked:", checkbox.checked);

// const formData = new FormData();
//      formData.append("cartoon_id", checkbox.value);
//      formData.append("saved", checkbox.checked ? "1" : "0");
//     fetch("../saveFunction.php", {
//         method: "POST",
//         body: formData

// })
//   .then(response => {
//     return response.text();
//   })
//   .then(data => {
//     console.log("PHP response:", data);
//      document.getElementById("saveResponse").textContent = data;

//     }) 
//     .catch(error => console.error("Error fetching image data:", error));

   }
