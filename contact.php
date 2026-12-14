<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Encouraging Children </title>
  <link rel="stylesheet" href="styles.css" type="text/css">
  <script src="doc.js"></script>
</head>
<body>
  
  <main>
     <?php include_once "header.php";?>
  </header>
  <header>
    <h1>Hi! I am Paridhi Singh from 6th class and Mount Vinson School.</h1>
    <p>This site is built only for Children.</p>
    <img src="https://previews.dropbox.com/p/thumb/ADRGhzCdZNnJJaDfnrfHwpzChWxOwaBo4lgjjlTjazJsIlZSpqeW9yjhIhNBfSymfGah8Y83GiL1hPZg0dSZaDE4axOxF-8y8XpQ5T9MmfEsPcnYnl1i-fEp2I5LJlm1ohA8PUbOupTk75PTEdVWbYYD_L5214faVlT4vWvcUPqEnEsi6zU4sfGR5ZHG6ulFw3iPoAaJ2GDibpWl0XYzIwKLZjErzSWo0NmfwHW0RavLJuJUHfpimdeDV0wZ1ZOIH_bS6-HS8N3MNXVLwpjyBZuSJkIx9Phzt5cgYzWAouHrQdjNdtObxFKUA7jN_BOru9sLyhV0Rw8hxumDHDVLtU_j/p.png?is_prewarmed=true"
  </header>

</head>

<div class="contact-card">
  <h2>Let's Connect!</h2>
 <p class="connect-subtitle"><B>Have a fun idea, question, or want to say hi? Fill out the form below</B></p>

  
  <form onsubmit="showAlert(event)">
  <label>First Name</label>
  <input type="text" id="fname" placeholder="Your name.." required>

  <form onsubmit="showAlert(event)">
  <label>Last Name</label>
  <input type="text" id="lname" placeholder="Your last name">

  <form onsubmit="showAlert(event)">
  <label>Country</label>
  <select id="country">
    <option value="India">India</option>
     <option value="USA">USA</option>
      <option value="Canada">Canada</option>
       <option value="Japan">Japan</option>
        <option value="Russia">Russia</option>
         <option value="Germany">Germany</option>
           <option value="Nepal">Nepal</option>
            <option value="Bhutan">Bhutan</option>
             <option value="Bangladesh">Bangladesh</option>
              <option value="Pakistan">Pakistan</option>
               <option value="Afghanistan">Afghanistan</option>
                <option value="China">China</option>
                 <option value="Tibet">Tibet</option>
                  <option value="Argentina">Argentina</option>
                   <option value="South Korea">South Korea</option>
                    <option value="North Korea">North Korea</option>
                     <option value="Italy">Italy</option>
                      <option value="England">England</option>
                       <option value="Algeria">Algeria</option>
                        <option value="Albania">Albania</option>
                         <option value="Indonesia">Indonesia</option>
                          <option value="Chile">Chile</option>
                           <option value="Australia">Australia</option>
                            <option value="Belgium">Belgium</option>
                             <option value="Brazil">Brazil</option>
                              <option value="Egypt">Egypt</option>
                               <option value="Denmark">Denmark</option>
                                <option value="Bolivia">Bolivia</option>
                                 <option value="France">France</option>
                                  <option value="Georgia">Georgia</option>
                                   <option value="Iran">Iran</option>
                                    <option value="Iraq">Iraq</option>

  </select>

  <button type="Click here to verify">Click here to verify</button>
</form>

<script>
  function showAlert(event) {
    event.preventDefault(); 
    var name = document.getElementById("fname").value;
    alert("Thank you " + name + "! Your message has been sent.");
  }
</script>
<button type="submit" onclick="alert('Thank you! Your message has been sent.')">
  Send Message 🚀
</button>

<footer>
    <p>Built with 💝 from Paridhi Singh.</p>
  </footer>

</body>
</html>


