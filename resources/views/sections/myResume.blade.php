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
    <div class="resume-content-container">
      <?php if ((Session::get('role_id') == 1)) :
        $id_user = Session::get('id_user');
        $sql = "select resume from career_users where id_user = '$id_user'";
        $query = $conn->query($sql);
        $row = $query->fetch_assoc();
      ?>
        <div class="resume-content-container-left-side">
          <div class="headline">
            <h3 style="color:#fff;">{{ trans('career.my-resume') }}</h3>
          </div>
          <div class="resume-container">
            <?php if ($row['resume'] == '') : ?>
              <p>{{ trans('career.no-resume') }}</p>
            <?php else : ?>
              <a href="../assets/resume/<?php echo $row['resume'] ?>" target="_blank" class="btn btn-secondary"><i class="fa-solid fa-download" style="color:white;  font-size:1rem;margin-right:.25rem;"></i> Resume</a>
            <?php endif; ?>
          </div>
        </div>
        <div class="resume-content-container-right-side">
          <div class="headline">
            <h3 style="color:#fff;">{{ trans('career.change-resume') }}</h3>
          </div>
          <div class="upload-resume-container">
            <img src="{{ asset('assets/img/pdf.png') }}" alt="" />
            <form method="POST" action="{{ route('career.change_resume') }}" enctype="multipart/form-data">
              @csrf
              <input name="resume" type="file" accept=".pdf" required="">
              <button type="submit" class="btn btn-secondary" name="changeResume">{{ trans('career.change-resume') }}</a>
            </form>
          </div>
        </div>
      <?php endif ?>
    </div>
  </div>
@endsection
