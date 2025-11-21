<style>
 
  .modal-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.2s;
    cursor: pointer;
  }
  .modal-card:hover {
    transform: scale(1.05);
  }
  .modal-card h5 {
    margin-top: 10px;
  }
  /* Optional: align your login button nicely */

</style>
</head>
<body>



<!-- Login Type Modal -->
<!-- Login Type Modal -->
<div
  class="modal fade"
  id="loginModal"
  tabindex="-1"
  aria-labelledby="loginModalLabel"
  aria-hidden="true"
>
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">
      <h4 class="text-center mb-4" id="loginModalLabel">Select Login Type</h4>
      <div class="row text-center">
        <div class="col-md-4 mb-3">
          <div
            class="modal-card"
            onclick="window.location.href='Login/student_login.php'"
          >
            <img
              src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png"
              alt="Student"
              width="70"
            />
            <h5>Student</h5>
          </div>
        </div>
        <div class="col-md-4 mb-3">
          <div
            class="modal-card"
            onclick="window.location.href='Login/staff_login.php'"
          >
            <img
              src="https://cdn-icons-png.flaticon.com/512/1995/1995574.png"
              alt="Staff"
              width="70"
            />
            <h5>Staff</h5>
          </div>
        </div>
        <div class="col-md-4 mb-3">
          <div
            class="modal-card"
            onclick="window.location.href='Login/admin_login.php'"
          >
            <img
              src="https://cdn-icons-png.flaticon.com/512/1570/1570887.png"
              alt="College Admin"
              width="70"
            />
            <h5>Admin</h5>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
