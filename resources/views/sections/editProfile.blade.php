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
.input-group>:not(:first-child):not(.dropdown-menu):not(.valid-tooltip):not(.valid-feedback):not(.invalid-tooltip):not(.invalid-feedback) {
    margin-right: calc(var(--bs-border-width) * -1);
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
    color:#000;
}
</style>
@section('content')

    <!--<< Breadcrumb Section Start >>-->
    <div class="dashboard-container space">
    @include('sections.dashboardSidebar')

    <div class="dashboard-inner-container">
      <div class="edit-jobseeker-profile-content-container">
        <?php if ((Session::get('role_id')) == 1) :
          $id_user = Session::get('id_user');
          $sql = "select * from career_users where id_user='$id_user'";
          $query = $conn->query($sql);
          $row = $query->fetch_assoc();

          // states info
          $state_id = $row['state_id'];
          $sql1 = "SELECT * from states where id = '$state_id'";
          $query1 = $conn->query($sql1);
          $row1 = $query1->fetch_assoc();

          // cities info
          $city_id = $row['city_id'];
          $sql2 = "SELECT * from districts_or_cities where id = '$city_id'";
          $query2 = $conn->query($sql2);
          $row2 = $query2->fetch_assoc();


          // education info
          $education_id = $row['education_id'];
          $sql4 = "SELECT * from education where id='$education_id'";
          $query4 = $conn->query($sql4);
          $row4 = $query4->fetch_assoc();
        ?>
          <div class="edit-profile-content-container-left-side">
            <div class="headline">
              <h3 style="color:#fff;">{{ trans('career.my-profile-details') }}</h3>
            </div>
            <div class="change-details-container">
              <div class="change-image-container">
                <?php if ($row['profile_pic'] != '') :
                ?>
                  <img class="profile-pic" src="../assets/images/<?php echo $row['profile_pic'] ?>" alt="" />
                <?php else : ?>
                  <img class="profile-pic" src="{{ asset('assets/img/user.png') }}" alt="" />
                <?php endif; ?>
              </div>
              <form method="post" class="change-image-form" action="{{ route('career.change_pic') }}" enctype="multipart/form-data">
                @csrf
                <input class="file-upload" type="file" name="picture" accept="image/*">
                <button type="submit" class="btn btn-secondary" name="myPic">{{ trans('career.changes-profile-picture') }}</button>
              </form>
            </div>
            <div class="edit-details-form">
              <form action="{{ route('career.change_profile') }}" method="post">
                @csrf
                <div class="input-group">
                  <label for="fullName">{{ trans('contact-us.your-name') }}</label>
                  <input type="text" name="fullname" value="<?php echo $row['fullname']; ?>" required>
                </div>
                <div class="input-group">
                  <label for="email">{{ trans('contact-us.your-email') }}</label>
                  <input type="email" name="email" value="<?php echo $row['email'] ?>" required>
                </div>
                <div class="input-group">
                  <label for="about">{{ trans('career.about-yourself') }}</label>
                  <textarea name="aboutme" cols="30" rows="10" placeholder="{{ trans('career.about-yourself') }}" required><?php echo $row['aboutme'] ?></textarea>
                </div>
                <div class="input-group">
                  <label for="headline">{{ trans('career.position') }}</label>
                  <input type="text" name="headline" value="<?php echo $row['headline'] ?>" placeholder="{{ trans('career.e-g-software-engineer') }}" required>
                </div>
                <div class="input-group">
                  <label for="phoneNumber">{{ trans('contact-us.your-phone') }}</label>
                  <input type="text" name="phoneno" placeholder="{{ trans('contact-us.your-phone') }}" value="<?php echo $row['contactno'] ?>" required>
                </div>
                <div class="input-group">
                  <label for="dateOfBirth">{{ trans('career.date-of-birth') }}</label>
                  <input type="date" name="dob" value="<?php echo $row['dob'] ?>" required>
                </div>
                <div class="input-group">
                  <label for="gender">{{ trans('career.gender') }}</label>
                  <input type="text" name="gender" placeholder="{{ trans('career.gender') }}" value="<?php echo $row['gender'] ?>" required>
                </div>
                <div class="input-group">
                  <label for="divisionOrState">{{ trans('career.state') }}</label>
                  <div class="select-container">
                    <select id="select-category" name="region" required>
                      <?php
                      if ($state_id !== null && $state_id != 0) {
                        echo '<option value="' . $state_id . '" selected>' . $row1['name'] . '</option>';
                      } else {
                        //echo '<option value="">';?>{{ trans('career.state') }}<?php '</option>';
                      }
                      $divisionSql = "SELECT * from states";
                      $divisionQuery = $conn->query($divisionSql);
                      while ($division = $divisionQuery->fetch_assoc()) {
                      ?>
                        <option value="<?php echo $division['id'] ?>"><?php echo $division['name'] ?></option>
                      <?php } ?>
                    </select>
                    <span class="custom-arrow"></span>
                  </div>
                </div>
                <div class="input-group">
                  <label for="cityOrDistrict">{{ trans('career.city') }}</label>
                  <div class="select-container">
                    <select id="select-category" name="city" required>
                      <?php
                      if ($city_id !== null && $city_id != 0) {
                        echo '<option value="' . $city_id . '" selected>' . $row2['name'] . '</option>';
                      } else {
                        //echo '<option value="">';?>{{ trans('career.city') }}<?php '</option>';
                      }
                      $districtOrCitySql = "SELECT * from districts_or_cities";
                      $districtOrCityQuery = $conn->query($districtOrCitySql);
                      while ($districtOrCity = $districtOrCityQuery->fetch_assoc()) {
                      ?>
                        <option value="<?php echo $districtOrCity['id'] ?>"><?php echo $districtOrCity['name'] ?></option>
                      <?php } ?>
                    </select>
                    <span class="custom-arrow"></span>
                  </div>
                </div>
                <div class="input-group">
                  <label for="residentialAddress">{{ trans('career.residential-address') }}</label>
                  <input type="text" name="address" placeholder="{{ trans('career.residential-address') }}" value="<?php echo $row['address'] ?>" required>
                </div>
                <div class="input-group">
                  <label for="highesteducation">{{ trans('career.highest-educational-level') }}</label>
                  <div class="select-container">
                    <select id="select-category" name="education">
                      <?php
                      if ($education_id !== null && $education_id != 0) {
                        echo '<option value="' . $education_id . '" selected>' . $row4['name'] . '</option>';
                      } else {
                        //echo '<option value="">';?>{{ trans('career.highest-educational-level') }}<?php '</option>';
                      }
                      $educationSql = "SELECT * from education";
                      $educationQuery = $conn->query($educationSql);
                      while ($education = $educationQuery->fetch_assoc()) {
                      ?>
                        <option value="<?php echo $education['id'] ?>"><?php echo $education['name'] ?></option>
                      <?php } ?>
                    </select>
                    <span class="custom-arrow"></span>
                  </div>
                </div>

                <div class=" input-group">
                  <label for="skills">{{ trans('career.skills') }}</label>
                  <textarea name="skills" cols="30" rows="5" placeholder="{{ trans('career.skills') }}" required><?php echo $row['skills']; ?></textarea>
                </div>
                <div class="button-container">
                  <button type="submit" name="myProfile" class="btn btn-secondary">{{ trans('career.save-changes') }}</button>
                </div>
              </form>
            </div>
          </div>
          <div class="edit-profile-content-container-right-side">

            <div class="password-container">
              <div class="headline">
                <h3 style="color:#fff;">{{ trans('career.change-password') }}</h3>
              </div>
              <div class="change-password-container">
                <form method="post" action="{{ route('career.change_password') }}">
                  @csrf
                  <div class="input-group">
                    <label for="new-password">{{ trans('career.new-password') }}</label>
                    <input name="newPassword" type="password" minlength="6" placeholder="{{ trans('career.new-password') }}" required>
                  </div>
                  <div class="input-group">
                    <label for="confirm-newPassword">{{ trans('career.confirm-new-password') }}</label>
                    <input type="password" minlength="6" placeholder="{{ trans('career.confirm-new-password') }}" required>
                  </div>
                  <button type="submit" name="myPassword" class="btn btn-secondary">{{ trans('career.change-password') }}</button>
                </form>
              </div>
            </div>

          </div>
        <?php endif; ?>
      </div>

      <div class="container space">
        <?php if ((Session::get('role_id')) == 2) :
          $id_company = Session::get('id_company');
          $sql = "select * from company where id_company='$id_company'";
          $query = $conn->query($sql);
          $row = $query->fetch_assoc();

          // states info
          $state_id = $row['state_id'];
          $sql1 = "SELECT * from states where id = '$state_id'";
          $query1 = $conn->query($sql1);
          $row1 = $query1->fetch_assoc();

          // cities info
          $city_id = $row['city_id'];
          $sql2 = "SELECT * from districts_or_cities where id = '$city_id'";
          $query2 = $conn->query($sql2);
          $row2 = $query2->fetch_assoc();

          //getting industry info
          $industry_id = $row['industry_id'];
          $sql3 =  "SELECT * FROM industry WHERE id = '$industry_id'";
          $query3 = $conn->query($sql3);
          $row3 = $query3->fetch_assoc();

          // education info
          // $education_id = $row['education_id'];
          // $sql4 = "SELECT * from education where id='$education_id'";
          // $query4 = $conn->query($sql4);
          // $row4 = $query4->fetch_assoc();
        ?>
          <div class="edit-profile-content-container-left-side">
            <div class="headline">
              <h3 style="color:#fff;">Profile Details</h3>
            </div>

            <div class="edit-details-form">
              <form action="{{ route('career.change_profile') }}" method="post">
                @csrf
                <div class="input-group">
                  <label for="fullName">Company's Name</label>
                  <input type="text" name="companyname" value="<?php echo $row['companyname']; ?>" required>
                </div>
                <div class="input-group">
                  <label for="email">{{ trans('contact-us.your-email') }}</label>
                  <input type="email" name="email" value="<?php echo $row['email'] ?>" required>
                </div>
                <div class="input-group">
                  <label for="about">{{ trans('career.about-yourself') }}</label>
                  <textarea name="aboutme" cols="30" rows="10" required><?php echo $row['aboutme'] ?></textarea>
                </div>
                <div class="input-group">
                  <label for="industry">Industry</label>
                  <div class="select-container">
                    <select id="select-category" name="industry" required>
                      <?php
                      if ($industry_id !== null && $industry_id != 0) {
                        echo '<option value="' . $industry_id . '" selected>' . $row1['name'] . '</option>';
                      } else {
                        echo '<option value="">Select Job Category</option>';
                      }
                      if ($industry_id !== null) {
                        echo '<option value="' . $industry_id . '" selected>' . $row3['name'] . '</option>';
                      } else {
                        echo '<option value="">Select Industry</option>';
                      }
                      $industrySql = "SELECT * from industry";
                      $industryQuery = $conn->query($industrySql);
                      while ($industry = $industryQuery->fetch_assoc()) {
                      ?>
                        <option value="<?php echo $industry['id'] ?>"><?php echo $industry['name'] ?></option>
                      <?php } ?>
                    </select>
                    <span class="custom-arrow"></span>
                  </div>
                </div>
                <div class="input-group">
                  <label for="phoneNumber">{{ trans('contact-us.your-phone') }}</label>
                  <input type="text" name="phoneno" value="<?php echo $row['contactno'] ?>" required>
                </div>
                <div class="input-group">
                  <label for="dateOfBirth">Date of Establishment</label>
                  <input type="date" name="esta_date" value="<?php echo $row['esta_date'] ?>" required>
                </div>
                <div class="input-group">
                  <label for="employees">No. of Employees</label>
                  <input type="number" name="empno" value="<?php echo $row['empno'] ?>" required>
                </div>
                <div class="input-group">
                  <label for="divisionOrState">{{ trans('career.state') }}</label>
                  <div class="select-container">
                    <select id="select-category" name="region" required>
                      <?php
                      if ($state_id !== null && $state_id != 0) {
                        echo '<option value="' . $state_id . '" selected>' . $row1['name'] . '</option>';
                      } else {
                        echo '<option value="">';?>{{ trans('career.state') }}<?php '</option>';
                      }
                      $divisionSql = "SELECT * from states";
                      $divisionQuery = $conn->query($divisionSql);
                      while ($division = $divisionQuery->fetch_assoc()) {
                      ?>
                        <option value="<?php echo $division['id'] ?>"><?php echo $division['name'] ?></option>
                      <?php } ?>
                    </select>
                    <span class="custom-arrow"></span>
                  </div>
                </div>
                <div class="input-group">
                  <label for="cityOrDistrict">{{ trans('career.city') }}</label>
                  <div class="select-container">
                    <select id="select-category" name="city" required>
                      <?php
                      if ($city_id !== null && $city_id != 0) {
                        echo '<option value="' . $city_id . '" selected>' . $row2['name'] . '</option>';
                      } else {
                        echo '<option value="">';?>{{ trans('career.city') }}<?php '</option>';
                      }
                      $districtOrCitySql = "SELECT * from districts_or_cities";
                      $districtOrCityQuery = $conn->query($districtOrCitySql);
                      while ($districtOrCity = $districtOrCityQuery->fetch_assoc()) {
                      ?>
                        <option value="<?php echo $districtOrCity['id'] ?>"><?php echo $districtOrCity['name'] ?></option>
                      <?php } ?>
                    </select>
                    <span class="custom-arrow"></span>
                  </div>
                </div>
                <div class="input-group">
                  <label for="residentialAddress">Office Address</label>
                  <input type="text" name="address" value="<?php echo $row['address'] ?>" required>
                </div>
                <div class="input-group">
                  <label for="websitelink">Website link</label>
                  <input type="text" name="website" value="<?php echo $row['website'] ?>" required>
                </div>
                <div class="button-container">
                  <button type="submit" name="companyProfile" class="btn btn-secondary">{{ trans('career.save-changes') }}</button>
                </div>
              </form>
            </div>
          </div>


        <?php endif; ?>
      </div>
      <div class="edit-jobseeker-profile-content-container">
        <?php if ((Session::get('role_id')) == 3) :
          $id_admin = $_SESSION['id_admin'];
          // getting the job details
          $sql = "SELECT * FROM admin WHERE id_admin='$id_admin'";
          $query = $conn->query($sql);
          $row = $query->fetch_assoc();

        ?>
          <div class="edit-profile-content-container-left-side">
            <div class="headline">
              <h3 style="color:#fff;">Admin Profile Details</h3>
            </div>
            <div class="change-details-container">
              <div class="change-image-container">
                <?php if ($row['profile_pic'] != '') :
                ?>
                  <img class="profile-pic" src="../assets/images/<?php echo $row['profile_pic'] ?>" alt="" />
                <?php else : ?>
                  <img class="profile-pic" src="{{ asset('assets/img/user.png') }}" alt="" />
                <?php endif; ?>
              </div>
              <form method="post" class="change-image-form" action="{{ route('career.change_pic') }}" enctype="multipart/form-data">
                <input class="file-upload" type="file" name="picture" accept="image/*">
                <button type="submit" class="btn btn-secondary" name="aPic">{{ trans('career.changes-profile-picture') }}</button>
              </form>
            </div>
            <div class="edit-details-form">
              <form action="{{ route('career.change_profile') }}" method="post">
                @csrf
                <div class="input-group">
                  <label for="fullName">{{ trans('contact-us.your-name') }}</label>
                  <input type="text" name="fullname" value="<?php echo $row['fullname']; ?>" required>
                </div>
                <div class="input-group">
                  <label for="email">{{ trans('contact-us.your-email') }}</label>
                  <input type="email" name="email" value="<?php echo $row['email'] ?>" required>
                </div>
                <div class="input-group">
                  <label for="phoneNumber">{{ trans('contact-us.your-phone') }}</label>
                  <input type="text" name="phoneno" placeholder="{{ trans('contact-us.your-phone') }}" value="<?php echo $row['contactno'] ?>" required>
                </div>
                <div class="input-group">
                  <label for="dateOfBirth">{{ trans('career.date-of-birth') }}</label>
                  <input type="date" name="dob" value="<?php echo $row['dob'] ?>" required>
                </div>
                <div class="input-group">
                  <label for="gender">{{ trans('career.gender') }}</label>
                  <input type="text" name="gender" placeholder="{{ trans('career.gender') }}" value="<?php echo $row['gender'] ?>" required>
                </div>

                <div class="input-group">
                  <label for="residentialAddress">{{ trans('career.residential-address') }}</label>
                  <input type="text" name="address" placeholder="{{ trans('career.residential-address') }}" value="<?php echo $row['address'] ?>" required>
                </div>

                <div class="button-container">
                  <button type="submit" name="aProfile" class="btn btn-secondary">{{ trans('career.save-changes') }}</button>
                </div>
              </form>
            </div>
          </div>
          <div class="edit-profile-content-container-right-side">
            <div class="password-container">
              <div class="headline">
                <h3 style="color:#fff;">{{ trans('career.change-password') }}</h3>
              </div>
              <div class="change-password-container">
                <form method="post" action="{{ route('career.change_password') }}">
                  @csrf
                  <div class="input-group">
                    <label for="new-password">{{ trans('career.new-password') }}</label>
                    <input name="newPassword" type="password" minlength="6" placeholder="{{ trans('career.new-password') }}" required>
                  </div>
                  <div class="input-group">
                    <label for="confirm-newPassword">{{ trans('career.confirm-new-password') }}</label>
                    <input type="password" minlength="6" placeholder="{{ trans('career.confirm-new-password') }}" required>
                  </div>
                  <button type="submit" name="aPassword" class="btn btn-secondary">{{ trans('career.change-password') }}</button>
                </form>
              </div>
            </div>

          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
@endsection
