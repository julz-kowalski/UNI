<?php
    $title = "Insert Event";
    include ('include/header.inc');
    include('include/nav.inc');


echo "<div class = 'form'>";
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        global $id;
        echo "<h1>Modify Event with id: $id</h1>";

        echo "<form id='eventForm' method='POST' action='eventqry.php?id=$id' enctype='multipart/form-data'>";
    } else{
        echo "<h1>Insert a new Event:</h1>";
        echo "<form id='eventForm' method='POST' action='eventqry.php' enctype='multipart/form-data'>";
    }
    ?>


            <label>Event Name:</label>
            <input type="text" id="name" name="name">
            <span id="name_error" style="display: none; color: red;">Event name is required</span>
            <br><br>

            <label>Location:</label>
            <input type="text" id="location" name="location">
            <span id="location_error"  style="display: none; color: red;">Location is required</span>
            <br><br>

            <label>Tech Skills:</label>
            <input type="text" id="skills" name="skills">
            <span id="skill_error" style="display: none; color: red;">Tech skills are required</span>
            <br><br>

            <label>Event Date:</label>
            <input type="date" id="date" name="date">
            <span id="date_error" style="display: none; color: red;">Event date is required</span>
            <br><br>


            <label>Image:</label>
            <input type="file" id="image" name="image">
            <span id="image_error" style="display: none; color: red;">Image is required</span>
            <br><br>

            <label>Description:</label>
            <br>
            <textarea id="description" name="description"></textarea>
            <span id="description_error" style="display: none; color: red;">Description is required</span>
            <br><br>

            <button type="submit">Add Event</button>
            <button><a href='index.php'>back</a></button>
            </form>

</div>

<script>
  if(isInt(" <?php echo "$id" ?>")){

  } else{
      document.getElementById('eventForm').addEventListener('submit', function(event){
          event.preventDefault()

          let isValid = true;
          document.querySelectorAll('.error').forEach(el => el.style.display = 'none');

          const eventName = document.getElementById('name').value.trim();
          if (eventName === ''){
              document.getElementById('name_error').style.display = 'block';
              isValid = false;
          }

          const location = document.getElementById('location').value.trim();
          if (location === ''){
              document.getElementById('location_error').style.display = 'block';
              isValid = false;
          }

          const techSkill = document.getElementById('skills').value.trim();
          if (techSkill === ''){
              document.getElementById('skill_error').style.display = 'block';
              isValid = false;
          }

          const eventDate = document.getElementById('date').value.trim();
          if (eventDate === ''){
              document.getElementById('date_error').style.display = 'block';
              isValid = false;
          }

          const description = document.getElementById('description').value.trim();
          if (description === ''){
              document.getElementById('description_error').style.display = 'block';
              isValid = false;
          }

          const image = document.getElementById('image').value;
          if (image === ''){
              document.getElementById('image_error').style.display = 'block';
              isValid = false;
          }

          if (isValid){
              this.submit();

          }
      });
    }
  </script>
    <?php
    include 'include/footer.inc';
    ?>
