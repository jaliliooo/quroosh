@extends('layout.main')


  <!-- css files -->
  <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
 <style>


body {
    font-family: "Cairo", sans-serif;
    font-size: 16px;
    font-weight: 400;
    color: var(--header) !important;
    line-height: 26px;
    overflow-x: hidden;
    -webkit-font-smoothing: antialiased;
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
                <h1 class="wow fadeInUp" data-wow-delay=".3s"><?php echo $jobDetails['jobtitle'] ?></h1>


            </div>
        </div>
    </div>

    <?php
    $job_id = $jobDetails['id_jobpost'];




  ?>
    <div id="browse-job-details">
      <div class="company-details-page-content">
        <div class="company-details-page-content-left-side">

          <div class="job-details-jobs-description">
            <div class="headline">
              <span class="icon-container">
                <i class="fa-solid fa-file-contract"></i>
              </span>
              <h3 style="color:#fff;">{{ trans('career.job-description') }}</h3>
            </div>
            <div class="description-wrapper">
              <span><?php echo $jobDetails['description'] ?></span>
            </div>
          </div>
          <div class="job-details-jobs-responsibility">
            <div class="headline">
              <span class="icon-container">
                <i class="fa-solid fa-suitcase"></i>
              </span>
              <h3 style="color:#fff;">{{ trans('career.primary-responsibilities') }}</h3>
            </div>
            <div class="description-wrapper">
              <span><?php echo $jobDetails['responsibility'] ?></span>
            </div>
          </div>
          <div class="job-details-jobs-skills">
            <div class="headline">
              <span class="icon-container">
                <i class="fa-solid fa-briefcase"></i>
              </span>
              <h3 style="color:#fff;">{{ trans('career.required-skills-abilities') }}</h3>
            </div>
            <div class="description-wrapper">
              <span><?php echo $jobDetails['skills_ability'] ?></span>
            </div>
          </div>
        </div>
        @if($isApplied)
        <div class="job-details-page-content-right-side">
            <div class="information-wrapper">
              <div class="apply-save-box">
                  <?php
                    $deadline = date_create($jobDetails['deadline']);
                    $now = date_create(date("Y-m-d"));
                    if ($now > $deadline) :
                    ?>
                      <a href="#" class="btn theme-btn">{{ trans('career.expired') }}<i class="utf-verified-badge"></i></a>
                    <?php else : ?>
                      <a href="{{ route('career.applyjob',$job_id) }}" class="btn theme-btn">{{ trans('career.apply-job') }}<i class="utf-verified-badge"></i></a>
                    <?php endif; ?>

              </div>
            </div>
          @endif

          <div class="information-wrapper">
            <div class="information-container">
              <div class="headline">
                <h3 style="color:#fff;">{{ trans('career.job-information') }}</h3>
              </div>
              <ul class="information-list-container">
                <li class="information-list-item">
                  <div class=" icon-container">
                    <i class="fa-solid fa-briefcase"></i>
                  </div>
                  <div class="info-container">
                    <span>{{ trans('career.job-vacancy') }}:</span>
                    <span><?php echo $jobDetails['jobtitle'] ?></span>
                  </div>
                </li>
                <li class="information-list-item">
                  <div class=" icon-container">
                    <i class="fa-solid fa-trophy"></i>
                  </div>
                  <div class="info-container">
                    <span>{{ trans('career.experience') }}:</span>
                    <span><?php echo $jobDetails['experience'] . " years" ?></span>
                  </div>
                </li>
                <li class="information-list-item">
                  <div class=" icon-container">
                    <i class="fa-solid fa-location-dot"></i>
                  </div>
                  <div class="info-container">
                    <span>{{ trans('contact-us.location') }}:</span>
                    <span><?php echo $jobDetails['states_name'] . "-" . $jobDetails['city_name'] ?></span>
                  </div>
                </li>
                <li class="information-list-item">
                  <div class=" icon-container">
                    <i class="fa-solid fa-briefcase"></i>
                  </div>
                  <div class="info-container">
                    <span>{{ trans('career.job-type') }}:</span>
                    <span><?php echo $jobDetails['job_type'] ?></span>
                  </div>
                </li>
                <li class="information-list-item">
                  <div class=" icon-container">
                    <i class="fa-solid fa-ribbon"></i>
                  </div>
                  <div class="info-container">
                    <span>{{ trans('career.qualification') }}:</span>
                    <span><?php echo $jobDetails['education_name'] ?></span>
                  </div>
                </li>
                <li class="information-list-item">
                  <div class=" icon-container">
                    <i class="fa-solid fa-clock"></i>
                  </div>
                  <div class="info-container">
                    <span>{{ trans('career.date-posted') }}:</span>
                    <span><?php echo $jobDetails['createdat'] ?></span>
                  </div>
                </li>
              </ul>
            </div>
          </div>
          <div class="information-wrapper">

          </div>
          <div class="information-wrapper">
            <div class="icon-with-deadline">
              <div class="icon-container">
                <i class="fa-solid fa-calendar-week"></i>
              </div>
              <h3>{{ trans('career.deadline') }}</h3>
            </div>
            <span><?php echo $jobDetails['deadline'] ?></span>
          </div>
        </div>
      </div>
    </div>
    @endsection




