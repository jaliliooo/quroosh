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
    <div class="dashboard-content-container">
      <?php if ((Session::get('role_id')) == 1) : ?>
        <div class="container-box">
          <div class="icon">
            <i class="fa-solid fa-briefcase"></i>
          </div>
          <h1>
            <?php
            $id_user = Session::get('id_user');
            $sql  = "select * from applied_jobposts where id_user = '$id_user'";
            $query = $conn->query($sql);
            echo $query->num_rows;
            ?>
          </h1>
          <span>{{ trans('career.applied-jobs') }}</span>
        </div>


      <?php endif; ?>
      <?php if ((Session::get('role_id')) == 2) : ?>
        <div class="container-box">
          <div class="icon">
            <i class="fa-solid fa-briefcase-medical"></i>
          </div>
          <h1>
            <?php
            $id_company = Session::get('id_company');
            $sql = "SELECT * FROM job_post WHERE id_company = '$id_company'";
            $query = $conn->query($sql);
            echo $query->num_rows;
            ?>
          </h1>
          <span>Jobs Posted</span>
        </div>
      <?php endif; ?>

      <?php if ((Session::get('role_id')) == 3) : ?>
        <div class="container-box">
          <div class="icon">
            <i class="fa-solid fa-briefcase-medical"></i>
          </div>
          <h1>
            <?php
            $sql = "SELECT * FROM job_post";
            $query = $conn->query($sql);
            echo $query->num_rows;
            ?>
          </h1>
          <span>Jobs</span>
        </div>
        <div class="container-box">
          <div class="icon">
            <i class="fa-solid fa-building"></i>
          </div>
          <h1>
            <?php
            $sql = "SELECT * FROM company";
            $query = $conn->query($sql);

            echo $query->num_rows;
            ?>
          </h1>
          <span>Companies/Employers</span>
        </div>
        <div class="container-box">
          <div class="icon">
            <i class="fa-solid fa-user"></i>
          </div>
          <h1>
            <?php
            $sql = "SELECT * FROM career_users";
            $query = $conn->query($sql);

            echo $query->num_rows;
            ?>
          </h1>
          <span>Job Seekers</span>
        </div>
      <?php endif; ?>
    </div>
  </div>
@endsection
