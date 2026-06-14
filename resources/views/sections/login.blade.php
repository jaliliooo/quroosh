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

    <!-- Page content -->
  <div class="container space">
    <div class="modal-content ">
      <div class="signin-form-part">
        <ul class="popup-tabs-nav-item">
          <li><a href="#login">{{ trans('career.log-in') }}</a></li>
          <li><a href="#register">{{ trans('career.register') }}</a></li>
        </ul>

        <div class="popup-container-part-tabs">
          <!-- Login -->
           <?php
           echo $_SESSION['message'] ?? '';
           ?>
          <div class="popup-tab-content-item" id="login">
            <form method="post" id="login-form" action="{{ route('career.career_login') }}">
            @csrf
              <input type="hidden" name="acctype" id="acctype" value="Applicant"/>
              <div class="input-group ">
                <input type="email" name="email" id="email" placeholder="{{ trans('contact-us.your-email') }}" required />
              </div>
              <div class="input-group ">
                <input type="password" name="password" id="password" placeholder="{{ trans('career.password') }}" required minlength="6" />
              </div>
            </form>
            <button class="btn btn-secondary-form theme-btn" type="submit" form="login-form" name="loginbtn">{{ trans('career.log-in') }} </button>
          </div>

          <!-- Register -->
          <div class="popup-tab-content-item" id="register">
            <form method="post" id="register-account-form" action="{{ route('career.career_register') }}">
            @csrf
              <input type="hidden" name="acctype" id="acctype" value="Applicant"/>
              <div class="input-group ">
                <input type="text" name="fullname" placeholder="{{ trans('contact-us.your-name') }}" required />
              </div>
              <div class="input-group ">
                <input type="email" name="email" placeholder="{{ trans('contact-us.your-email') }}" required />
              </div>
              <div class="input-group ">
                <input type="password" name="password" placeholder="{{ trans('career.password') }}" required minlength="6" />
              </div>
              <div class="input-group ">
                <input type="password" name="passwordrepeat" placeholder="{{ trans('career.repeat-password') }}" required minlength="6" />
              </div>
              <button class="btn btn-secondary-form theme-btn" type="submit" id="regisbtn" name="registerbtn">{{ trans('career.register') }}</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
