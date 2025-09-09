<!-- Post Property Modal -->
<div class="modal fade" id="postPropertyModal" tabindex="-1" role="dialog" aria-labelledby="postPropertyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="postPropertyModalLabel">Post Property</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
        <!-- Post Property Form -->
        <form id="postPropertyForm" method="post" action="api/postproperty_submit.php" enctype="multipart/form-data">
          <div class="form-group">
            <label for="propertyName">Property Name:</label>
            <input type="text" class="form-control" id="propertyName" name="name" required>
          </div>
          
          <div class="form-group">
            <label for="city">City:</label>
            <select name="city_id" class="form-control" required>
              <option value="2">Mumbai</option>
              <option value="1">Delhi</option>
              <option value="3">Bengaluru</option>
              <option value="4">Hyderabad</option>
            </select>
          </div>
          
          <div class="form-group">
            <label for="address">Address:</label>
            <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
          </div>
          
          <div class="form-group">
            <label for="gender">Gender Preference:</label>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" id="genderMale" value="male" name="gender" required>
              <label class="form-check-label" for="genderMale">Male</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" id="genderFemale" value="female" name="gender" required>
              <label class="form-check-label" for="genderFemale">Female</label>
            </div>
          </div>
          
          <div class="form-group">
            <label for="description">Description:</label>
            <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
          </div>
          
          <div class="form-group">
            <label for="price">Price per Month (₹):</label>
            <input type="number" min="0" class="form-control" id="price" name="price" required>
          </div>
          
          <div class="form-group">
            <label for="images">Upload Images:</label>
            <input type="file" class="form-control" id="images" name="image[]" multiple accept="image/*">
            <p class="showcase">You can upload multiple images to showcase your property.</p>
          </div>
          
          <h4 class="showcase">Amenities:</h4>
          <div class="form-group amenities">
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="checkbox" id="wifi" name="amenities[]" value="wifi">
              <label class="form-check-label" for="wifi">Wi-Fi</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="checkbox" id="laundry" name="amenities[]" value="laundry">
              <label class="form-check-label" for="laundry">Laundry</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="checkbox" id="ac" name="amenities[]" value="ac">
              <label class="form-check-label" for="ac">Air Conditioning</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="checkbox" id="meals" name="amenities[]" value="meals">
              <label class="form-check-label" for="meals">Meals</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="checkbox" id="parking" name="amenities[]" value="parking">
              <label class="form-check-label" for="parking">Parking</label>
            </div>
          </div>
          
          <button type="submit" class="btn btn-primary">Submit Listing</button>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
        </div>
        </form>
      </div>
  </div>
</div>

<!-- Success Modal -->
<div id="successModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="successModalLabel">Success</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p id="modalMessage">Property successfully added.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- JavaScript for AJAX Submission and Success Modal Display -->
<script>
document.getElementById("postPropertyForm").addEventListener("submit", function(event) {
    event.preventDefault();

    const formData = new FormData(this);
    fetch("api/postproperty_submit.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "success") {
            document.getElementById("modalMessage").textContent = data.message;
            $("#successModal").modal("show");
            $("#postPropertyModal").modal("hide");
            this.reset();
            document.getElementById("images").value = ""; // clear files
        } else {
            alert(data.message);
        }
    })
    .catch(error => console.error("Error:", error));
});
</script>
