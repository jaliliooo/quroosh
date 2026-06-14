
@php
include "includes/conn.php";
@endphp
<aside class="sidebar">
  <div class="dashboard-profile-box">
    <!-- job seeker sidebar -->
    <?php if ((Session::get('role_id')) == 1) :
      $id_user = Session::get('id_user');
      // getting the job details
      $sql = "SELECT * FROM career_users WHERE id_user='$id_user'";
      $query = $conn->query($sql);
      $row = $query->fetch_assoc();
    ?>
      <div class="user-profile-text">
        <span class="fullname"><?php echo $row['fullname'] ?></span>
      </div>
    <?php endif; ?>
    <!-- employer sidebar -->
    <?php if ((Session::get('role_id')) == 2) :
      $id_company = Session::get('id_company');
      // getting the job details
      $sql = "SELECT * FROM company WHERE id_company='$id_company'";
      $query = $conn->query($sql);
      $row = $query->fetch_assoc();
    ?>
      <div class="user-profile-text">
        <span class="fullname"><?php echo $row['companyname'] ?></span>
      </div>
    <?php endif; ?>

    <!-- admin sidebar -->
    <?php if ((Session::get('role_id')) == 3) :
      $id_admin = $_SESSION['id_admin'];
      // getting the admin details
      $sql = "SELECT * FROM admin WHERE id_admin='$id_admin'";
      $query = $conn->query($sql);
      $row = $query->fetch_assoc();
    ?>
      <div class="user-profile-text">
        <span class="fullname"><?php echo $row['fullname'] ?></span>
      </div>
    <?php endif; ?>
  </div>
  <ul>
    <!-- Job seeker -->
    <?php if ((Session::get('role_id')) == 1) : ?>
      <li><a href="{{ route('career.career_dashboard') }}">
          <span class="icon-container">
            <i class="fa-solid fa-table-cells-large"></i>
          </span> {{ trans('career.dashboard') }}
        </a></li>
      <li><a href="{{ route('career.career_myresume') }}"><span class="icon-container">
            <i class="fa-sharp fa-solid fa-file-pdf"></i>
          </span> {{ trans('career.manage-resume') }}</a></li>
      <li><a href="{{ route('career.career_editprofile') }}"><span class="icon-container">
            <i class="fa-solid fa-user"></i>
          </span> {{ trans('career.edit-profile') }}</a></li>
      <li><a href="{{ route('career.career_logout') }}"><span class="icon-container">
            <i class="fa-solid fa-power-off"></i>
          </span> {{ trans('career.logout') }}</a></li>
    <?php endif; ?>
    <?php if ((Session::get('role_id')) == 2) : ?>
      <li><a href="{{ route('career.career_dashboard') }}">
          <span class="icon-container">
            <i class="fa-solid fa-table-cells-large"></i>
          </span> {{ trans('career.dashboard') }}
        </a></li>
      <li><a href="{{ route('career.career_add_job') }}"><span class="icon-container">
            <i class="fa-solid fa-file-circle-plus"></i>
          </span>{{ trans('career.add-new-job') }}</a></li>
      <li><a href="{{ route('career.career_manage_job') }}"><span class="icon-container">
            <i class="fa-solid fa-file-pen"></i>
          </span>{{ trans('career.manage-jobs') }}</a></li>
      <li><a href="{{ route('career.career_manage_applications') }}"><span class="icon-container">
            <i class="fa-sharp fa-solid fa-file-pdf"></i>
          </span>{{ trans('career.manage-applications') }}</a></li>
      <li><a href="{{ route('career.career_logout') }}"><span class="icon-container">
            <i class="fa-solid fa-power-off"></i>
          </span> {{ trans('career.logout') }}</a></li>
    <?php endif; ?>
    <?php if (Session::get('role_id') == 3) : ?>
      <li><a href="{{ route('career.career_dashboard') }}">
          <span class="icon-container">
            <i class="fa-solid fa-table-cells-large"></i>
          </span> {{ trans('career.dashboard') }}
        </a></li>
      <li><a href="./allJobPost.php"><span class="icon-container">
            <i class="fa-solid fa-briefcase"></i>
          </span>All Job Posts
          <?php $sql = "SELECT * FROM job_post";
          $query = $conn->query($sql);
          echo '<span style="background-color:#101935;padding:0px 0.5rem;border-radius:50%;margin-left:1rem;" >' . $query->num_rows . '</span>' ?> </a></li>
      <li><a href="./allCompanies.php"><span class="icon-container">
            <i class="fa-solid fa-building"></i>
          </span>All Companies <?php $sql = "SELECT * FROM company";
                                $query = $conn->query($sql);
                                echo '<span style="background-color:#101935;padding:0px 0.5rem;border-radius:50%;margin-left:1rem;" >' . $query->num_rows . '</span>' ?>
        </a> </li>

      <li><a href="./allJobSeekers.php"><span class="icon-container">
            <i class="fa-solid fa-people-group"></i>
          </span>All Job Seekers <?php $sql = "SELECT * FROM career_users";
                                  $query = $conn->query($sql);
                                  echo '<span style="background-color:#101935;padding:0px 0.5rem;border-radius:50%;margin-left:1rem;" >' . $query->num_rows . '</span>' ?>
        </a></li>
      <li><a href="./adminUsers.php"><span class="icon-container">
            <i class="fa-solid fa-circle-user"></i>
          </span>Users - Admin<?php $sql = "SELECT * FROM admin";
                              $query = $conn->query($sql);
                              echo '<span style="background-color:#101935;padding:0px 0.5rem;border-radius:50%;margin-left:1rem;" >' . $query->num_rows . '</span>' ?></a></li>
      <li><a href="{{ route('career.career_editprofile') }}"><span class="icon-container">
            <i class="fa-solid fa-user"></i>
          </span> {{ trans('career.edit-profile') }}</a></li>
      <li><a href="{{ route('career.career_logout') }}"><span class="icon-container">
            <i class="fa-solid fa-power-off"></i>
          </span> {{ trans('career.logout') }}</a></li>
    <?php endif; ?>
  </ul>
</aside>
