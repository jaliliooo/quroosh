@extends('layout.main')
@php
include "includes/conn.php";
@endphp

  <!-- css files -->
  <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
 <style>
        .job-status, .job-category-info, .date-info, .salary-info, .location-info, .company-name-info, .contact-info, .education-info, .email-info, .applicants-info {
    font-size: 0.8rem;
    font-weight: bold;
    padding: 0 0.5rem;
    display: flex;
    justify-content: unset;
    align-items: center;
    color: var(--header);
    box-shadow: var(--box-shadow);
}

body {
    font-family: "Cairo", sans-serif;
    font-size: 16px;
    font-weight: 400;
    color: var(--header) !important;
    line-height: 26px;
    overflow-x: hidden;
    -webkit-font-smoothing: antialiased;
}

label {
    margin-bottom: 0.5em;
    margin-top: -0.3em;
    display: block;
    color: var(--header) !important;
    font-family: "Cairo", sans-serif;
    font-size: 16px;
}

.job-info-container i:first-child {
    color: var(--header);
}
</style>
@section('content')

    <!--<< Breadcrumb Section Start >>-->
    <div class="dashboard-container space">
    @include('sections.dashboardSidebar')
    <div class="manage-job-content-container">
      <div class="headline">
        <h3 style="color:#fff;">My Jobs Listings</h3>
      </div>
      <?php
      $id_company  = Session::get('id_company');

      $sql = "SELECT * from job_post where id_company = '$id_company' order by id_jobpost desc";
      $result = $conn->query($sql);

      while ($row = $result->fetch_assoc()) {
        $id_jobpost = $row['id_jobpost'];
        $jobtitle = $row['jobtitle'];
        $city_id = $row['city_id'];
        $industry_id = $row['industry_id'];
        $job_status_id = $row['job_status'];
        $minimum_salary = $row['minimumsalary'];
        $maximum_salary = $row['maximumsalary'];
        $create_date = $row['createdat'];
        $location = $conn->query("SELECT name from districts_or_cities where id = '$city_id'");
        $job_category = $conn->query("SELECT name from industry where id = '$industry_id'");
        $job_type = $conn->query("SELECT type from job_type where id = '$job_status_id'");
        $profile_pic = $conn->query("SELECT profile_pic from company where id_company = '$id_company'");

        $hash = md5($id_jobpost);

        $location = $location->fetch_assoc();
        $job_category = $job_category->fetch_assoc();
        $job_type = $job_type->fetch_assoc();
        $profile_pic = $profile_pic->fetch_assoc();
      ?>
        <div class="job-item-container">

          <div class="job-info-container">
            <div class="job-info-upper-area">
              <span class=" validity-active">Active</span>
              <div class="activity-container">
                <a href="../jobDetails.php?key=<?php echo $hash . '&id=' . $id_jobpost ?>"><i class="fa-solid fa-eye"></i></a>
                <a href="./editJob.php?key=<?php echo $hash . '&id=' . $id_jobpost ?>"><i class="fa-solid fa-pen-to-square"></i></a>
                <a href="../process/deleteJobs.php?key=<?php echo $hash . '&id=' . $id_jobpost ?>"><i class="fa-solid fa-trash"></i></a>
              </div>
            </div>
            <div class="title-with-job-status">
              <h3> <?php echo $jobtitle; ?> </h3>

            </div>

            <div class="others-info">
              <div class="job-status">
                <i class="fa-solid fa-briefcase"></i>
                <span><?php echo $job_type['type'] ?></span>
              </div>
              <div class="job-category-info">
                <i class="fa-solid fa-briefcase"></i>
                <span><?php echo $job_category['name'] ?></span>
              </div>
              <div class="date-info">
                <i class="fa-solid fa-calendar-days"></i>
                <span><?php echo $create_date; ?></span>
              </div>

              <div class="location-info">
                <i class="fa-solid fa-location-dot"></i>
                <span><?php echo $location['name'] ?></span>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
@endsection
