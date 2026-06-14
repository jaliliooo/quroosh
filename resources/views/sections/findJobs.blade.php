@extends('layout.main')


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
.input-group input, textarea, select {

    color:#000;
}
</style>
@section('content')

    <!--<< Breadcrumb Section Start >>-->
    <div class="breadcrumb-wrapper bg-cover">
        <div class="border-shape">
            <img data-src="{{ asset('assets/img/element.png') }}" >
        </div>
        <div class="line-shape">
            <img data-src="{{ asset('assets/img/line-element.png') }}" >
        </div>
        <div class="container">
            <div class="page-heading">
                <h1 class="wow fadeInUp" data-wow-delay=".3s">{{ trans('career.career') }}</h1>

            </div>
        </div>
    </div>

    <section class="page-content" style="text-align:unset;">
      <div class="page-content-left-side">

        <div class="sidebar-container">
  <div class="keyword-search-container">
    <div class="search-form-container">
      <form method="post" action="{{ route('career.search') }}">
        @csrf
        <div class="input-group">
          <label for="search-keyword">{{ trans('career.search-keywords') }}</label>
          <div class="line line-light line-light-left"></div>
          <div class="search-input-wrapper">
            <input type="search" name="searchKeyword" placeholder="{{ trans('career.search-keywords') }}..." required>
            <button type="submit" name="submitSearch"><i class="fa-solid fa-magnifying-glass"></i></button>
          </div>
        </div>
      </form>
    </div>
  </div>
  <div class="location-search-container">
    <div class="search-form-container">
      <form method="post" action="{{ route('career.search') }}">
        @csrf
        <div class="input-group">
          <label for="location-keyword">{{ trans('contact-us.location') }}</label>
          <div class="line line-light line-light-left"></div>
          <div class="select-container">
            <select id="select-category" name="location_search">
              <option value="">{{ trans('career.all-locations') }}</option>
              <?php

              foreach ($districtOrCities  as  $districtOrCity) {
              ?>
                <option value="<?php echo $districtOrCity['id'] ?>"><?php echo $districtOrCity['name'] ?></option>
              <?php } ?>
            </select>
            <span class="custom-arrow"></span>
          </div>
        </div>
        <button type="submit" class="theme-btn" name="submitSearch">{{ trans('career.search') }}</button>
      </form>
    </div>
  </div>
  <div class="location-search-container">
    <div class="search-form-container">
      <form method="post" action="{{ route('career.search') }}">
        @csrf
        <div class="input-group">
          <label for="category-keyword">{{ trans('career.category') }}</label>
          <div class="line line-light line-light-left"></div>
          <div class="select-container">
            <select id="select-category" name="category_search">
              <option value="">{{ trans('career.all-categories') }}</option>
              <?php

              foreach ($jobCategories as  $jobCategory) {
              ?>
                <option value="<?php echo $jobCategory['id'] ?>"><?php echo $jobCategory['name'] ?></option>
              <?php } ?>
            </select>
            <span class="custom-arrow"></span>
          </div>
        </div>
        <button type="submit" class="theme-btn" name="submitSearch">{{ trans('career.search') }}</button>
      </form>
    </div>
  </div>
  <div class="job-type-search-container">
    <div class="search-form-container">
      <form method="post" action="{{ route('career.search') }}">
        @csrf
        <div class="input-group">
          <label for="type-keyword">{{ trans('career.job-type') }}</label>
          <div class="line line-light line-light-left"></div>
          <div class="select-container">
            <select id="select-category" name="job_type_search">
              <option value="">{{ trans('career.all-job-types') }}</option>
              <?php

              foreach ($jobsType as $jobType) {
              ?>
                <option value="<?php echo $jobType['id'] ?>"><?php echo $jobType['type'] ?></option>
              <?php } ?>
            </select>
            <span class="custom-arrow"></span>
          </div>
        </div>
        <button type="submit" class="theme-btn" name="submitSearch">{{ trans('career.search') }}</button>
      </form>
    </div>
  </div>
</div>

      </div>
      <div class="page-content-right-side">
        <div class="headline">
          <span class="icon-container">
            <i class="fa-solid fa-magnifying-glass"></i>
          </span>
          <h3 style="color:#fff;">{{ trans('career.jobs-listing-results') }}</h3>
        </div>
        <?php


        foreach ($job_post as $row) {
          $hash = md5($row['id_jobpost']);
          $job_id = $row['id_jobpost'];
          $id_company = $row['id_company'];
          $jobtitle = $row['jobtitle'];
          $city_id = $row['city_id'];
          $industry_id = $row['industry_id'];
          $job_status_id = $row['job_status'];
          $minimum_salary = $row['minimumsalary'];
          $maximum_salary = $row['maximumsalary'];
          $create_date = $row['createdat'];


        ?>
          <a href="{{ route('career.details',$job_id) }}">
            <div class="job-item-container">

              <div class="job-info-container">
                <div class="job-info-left-side">
                  <div class="job-status">
                    <i class="fa-solid fa-briefcase"></i>
                    <span><?php echo $row['job_type'] ?></span>
                  </div>
                  <h3> <?php echo $jobtitle; ?> </h3>
                  <div class="others-info">
                    <div class="job-category-info">
                      <i class="fa-solid fa-briefcase"></i>
                      <span><?php echo $row['job_category'] ?></span>
                    </div>
                    <div class="date-info">
                      <i class="fa-solid fa-calendar-days"></i>
                      <span><?php echo $create_date; ?></span>
                    </div>
                    <div class="location-info">
                      <i class="fa-solid fa-location-dot"></i>
                      <span><?php echo $row['city_name'] ?></span>
                    </div>
                  </div>

                </div>
                <div class="job-info-right-side">
                  <?php
                  $deadline = date_create($row['deadline']);
                  $now = date_create(date("y-m-d"));
                  if ($now < $deadline) {
                    echo "<span class=" . "validity-active" . ">";?>{{ trans('career.active') }}<?php echo "</span>";
                  } else {
                    echo "<span class=" . "validity-expired" . ">";?>{{ trans('career.expired') }}<?php echo "</span>";
                  }
                  ?>
                </div>
              </div>
            </div>
          </a>
        <?php } ?>
      </div>
    </section>
@endsection
