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
    <div class="manage-jobs-container">
      <div class="headline">
        <h3  style="color:#fff;">Job Applications</h3>
      </div>
      <?php
      $id_company = Session::get('id_company');

      $id_jobpost_array = array();

      $sql =  "SELECT  * FROM applied_jobposts WHERE id_company = '$id_company' ";
      $query = $conn->query($sql);
      while ($row = $query->fetch_assoc()) {
        $id_jobpost = $row['id_jobpost'];

        if (!in_array($id_jobpost, $id_jobpost_array)) {
          array_push($id_jobpost_array, $id_jobpost);
          $sql1 =  "SELECT * FROM job_post WHERE id_company = '$id_company' AND id_jobpost = '$id_jobpost'";
          $query1 = $conn->query($sql1);
          while ($row1 = $query1->fetch_assoc()) {
            $city_id = $row1['city_id'];
            $industry = $row1['industry_id'];
            $jobtype = $row1['job_status'];
            $location = $conn->query("SELECT name FROM districts_or_cities WHERE id = '$city_id'");
            $category = $conn->query("SELECT name FROM industry WHERE id = '$industry'");
            $profile_pic = $conn->query("SELECT profile_pic FROM company WHERE id_company = '$id_company'");
            $jobtype = $conn->query("SELECT type FROM job_type WHERE id = '$jobtype'");
            $jobtype = $jobtype->fetch_assoc();
            $location = $location->fetch_assoc();
            $category = $category->fetch_assoc();
            $profile_pic = $profile_pic->fetch_assoc();
      ?>
            <div class="job-item-container">

              <div class="job-info-container">
                <?php
                $sql2 = "SELECT * from applied_jobposts where id_jobpost = '$id_jobpost'";
                $query2 = $conn->query($sql2);

                echo '<div><a class="validity-active btn-green" href="viewApplications.php?hash=' . md5($id_jobpost) . '&id=' . $id_jobpost . '" >' . $query2->num_rows . ' Applications <i class="fa-regular fa-eye" style="color:white; font-size:.85rem;" ></i></a></div>';
                ?>
                <div class="title-with-status">
                  <h3><?php echo $row1["jobtitle"] ?></h3>

                  <span class="validity-active btn-green">Active</span>
                </div>
                <div class="others-info">
                  <div class="job-category-info">
                    <i class="fa-solid fa-briefcase"></i>
                    <span><?php echo $category['name'] ?></span>
                  </div>
                  <div class="date-info">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span><?php echo $row1['createdat'] ?></span>
                  </div>
                  <div class="job-status">
                    <i class="fa-solid fa-briefcase"></i>
                    <span><?php echo $jobtype['type'] ?></span>
                  </div>
                  <div class="location-info">
                    <i class="fa-solid fa-location-dot"></i>
                    <span><?php echo $location['name'] ?></span>
                  </div>
                </div>
              </div>
            </div>
        <?php }
        } ?>
      <?php
      } ?>
    </div>
  </div>
@endsection
