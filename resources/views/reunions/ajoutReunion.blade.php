@extends('admin.dashboardAdmin')
@section('content')


<div class="section-block mb-5"></div>
<div class="dashboard-heading mb-5">
    <h3 class="fs-22 font-weight-semi-bold">Programmer une réunion</h3>

    <form method="post" class="form-inline float-end mb-3">
        <div class="input-group">
            <input class="form-control form--control form--control-gray ps-3" type="text" name="search"
                placeholder="Search for anything" />
            <span class="la la-search search-icon input-group-text"></span>
        </div>
    </form>

    <form action="#"  style="margin-top:08%" >
        <div class="card card-item">
            <div class="card-body">
                <h3 class="fs-22 font-weight-semi-bold pb-2">Basic info</h3>
                <div class="divider"><span></span></div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Course Title</label>
                            <input class="form-control form--control ps-3" type="text" name="text"
                                placeholder="e.g. Learn JavaScript for Beginners " />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Course Subtitle</label>
                            <input class="form-control form--control ps-3" type="text" name="text"
                                placeholder="e.g. Empower yourself with this comprehensive JavaScript course." />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Instructor's Name</label>
                            <input class="form-control form--control ps-3" type="text" name="text"
                                placeholder="Your name" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Course Category</label>
                            <input class="form-control form--control tags-input" type="text" name="text"
                                placeholder="e.g. Javascript" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Total Class</label>
                            <input class="form-control form--control ps-3" type="text" name="text"
                                placeholder="Total courses" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Course Hours</label>
                            <input class="form-control form--control ps-3" type="text" name="text"
                                placeholder="e.g. 30" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Course Price</label>
                            <input class="form-control form--control ps-3" type="text" name="text"
                                placeholder="e.g. 79" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="label-text">Course Language</label>
                            <input class="form-control form--control ps-3" type="text" name="text"
                                placeholder="e.g. English" />
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-12">
                        <label class="label-text">Date of Completion</label>
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group select2-full-wrapper">
                                    <div class="select-container w-auto">
                                        <select class="select-container-select">
                                            <option value="0" selected="">Day</option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                            <option value="9">9</option>
                                            <option value="10">10</option>
                                            <option value="11">11</option>
                                            <option value="12">12</option>
                                            <option value="13">13</option>
                                            <option value="14">14</option>
                                            <option value="15">15</option>
                                            <option value="16">16</option>
                                            <option value="17">17</option>
                                            <option value="18">18</option>
                                            <option value="19">19</option>
                                            <option value="20">20</option>
                                            <option value="21">21</option>
                                            <option value="22">22</option>
                                            <option value="23">23</option>
                                            <option value="24">24</option>
                                            <option value="25">25</option>
                                            <option value="26">26</option>
                                            <option value="27">27</option>
                                            <option value="28">28</option>
                                            <option value="29">29</option>
                                            <option value="30">30</option>
                                            <option value="31">31</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group select2-full-wrapper">
                                    <div class="select-container w-auto">
                                        <select class="select-container-select">
                                            <option value="0" selected="">Month</option>
                                            <option value="1">January</option>
                                            <option value="2">Febuary</option>
                                            <option value="3">March</option>
                                            <option value="4">April</option>
                                            <option value="5">May</option>
                                            <option value="6">Jun</option>
                                            <option value="7">July</option>
                                            <option value="8">August</option>
                                            <option value="9">September</option>
                                            <option value="10">October</option>
                                            <option value="11">November</option>
                                            <option value="12">December</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group select2-full-wrapper">
                                    <div class="select-container w-auto">
                                        <select class="select-container-select">
                                            <option value="0" selected="">Year</option>
                                            <option value="2020">2020</option>
                                            <option value="2019">2019</option>
                                            <option value="2018">2018</option>
                                            <option value="2017">2017</option>
                                            <option value="2016">2016</option>
                                            <option value="2015">2015</option>
                                            <option value="2014">2014</option>
                                            <option value="2013">2013</option>
                                            <option value="2012">2012</option>
                                            <option value="2011">2011</option>
                                            <option value="2010">2010</option>
                                            <option value="2009">2009</option>
                                            <option value="2008">2008</option>
                                            <option value="2007">2007</option>
                                            <option value="2006">2006</option>
                                            <option value="2005">2005</option>
                                            <option value="2004">2004</option>
                                            <option value="2003">2003</option>
                                            <option value="2002">2002</option>
                                            <option value="2001">2001</option>
                                            <option value="2000">2000</option>
                                            <option value="1999">1999</option>
                                            <option value="1998">1998</option>
                                            <option value="1997">1997</option>
                                            <option value="1996">1996</option>
                                            <option value="1995">1995</option>
                                            <option value="1994">1994</option>
                                            <option value="1993">1993</option>
                                            <option value="1992">1992</option>
                                            <option value="1991">1991</option>
                                            <option value="1990">1990</option>
                                            <option value="1989">1989</option>
                                            <option value="1988">1988</option>
                                            <option value="1987">1987</option>
                                            <option value="1986">1986</option>
                                            <option value="1985">1985</option>
                                            <option value="1984">1984</option>
                                            <option value="1983">1983</option>
                                            <option value="1982">1982</option>
                                            <option value="1981">1981</option>
                                            <option value="1980">1980</option>
                                            <option value="1979">1979</option>
                                            <option value="1978">1978</option>
                                            <option value="1977">1977</option>
                                            <option value="1976">1976</option>
                                            <option value="1975">1975</option>
                                            <option value="1974">1974</option>
                                            <option value="1973">1973</option>
                                            <option value="1972">1972</option>
                                            <option value="1971">1971</option>
                                            <option value="1970">1970</option>
                                            <option value="1969">1969</option>
                                            <option value="1968">1968</option>
                                            <option value="1967">1967</option>
                                            <option value="1966">1966</option>
                                            <option value="1965">1965</option>
                                            <option value="1964">1964</option>
                                            <option value="1963">1963</option>
                                            <option value="1962">1962</option>
                                            <option value="1961">1961</option>
                                            <option value="1960">1960</option>
                                            <option value="1959">1959</option>
                                            <option value="1958">1958</option>
                                            <option value="1957">1957</option>
                                            <option value="1956">1956</option>
                                            <option value="1955">1955</option>
                                            <option value="1954">1954</option>
                                            <option value="1953">1953</option>
                                            <option value="1952">1952</option>
                                            <option value="1951">1951</option>
                                            <option value="1950">1950</option>
                                            <option value="1949">1949</option>
                                            <option value="1948">1948</option>
                                            <option value="1947">1947</option>
                                            <option value="1946">1946</option>
                                            <option value="1945">1945</option>
                                            <option value="1944">1944</option>
                                            <option value="1943">1943</option>
                                            <option value="1942">1942</option>
                                            <option value="1941">1941</option>
                                            <option value="1940">1940</option>
                                            <option value="1939">1939</option>
                                            <option value="1938">1938</option>
                                            <option value="1937">1937</option>
                                            <option value="1936">1936</option>
                                            <option value="1935">1935</option>
                                            <option value="1934">1934</option>
                                            <option value="1933">1933</option>
                                            <option value="1932">1932</option>
                                            <option value="1931">1931</option>
                                            <option value="1930">1930</option>
                                            <option value="1929">1929</option>
                                            <option value="1928">1928</option>
                                            <option value="1927">1927</option>
                                            <option value="1926">1926</option>
                                            <option value="1925">1925</option>
                                            <option value="1924">1924</option>
                                            <option value="1923">1923</option>
                                            <option value="1922">1922</option>
                                            <option value="1921">1921</option>
                                            <option value="1920">1920</option>
                                            <option value="1919">1919</option>
                                            <option value="1918">1918</option>
                                            <option value="1917">1917</option>
                                            <option value="1916">1916</option>
                                            <option value="1915">1915</option>
                                            <option value="1914">1914</option>
                                            <option value="1913">1913</option>
                                            <option value="1912">1912</option>
                                            <option value="1911">1911</option>
                                            <option value="1910">1910</option>
                                            <option value="1909">1909</option>
                                            <option value="1908">1908</option>
                                            <option value="1907">1907</option>
                                            <option value="1906">1906</option>
                                            <option value="1905">1905</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label class="label-text">Course Description</label>
                            <textarea class="form-control form--control user-text-editor ps-3" name="message">
                  Write course description here</textarea>
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                    <div class="col-lg-12">
                        <div class="form-group mb-0">
                            <label class="label-text">Course picture</label>
                            <div class="file-upload-wrap">
                                <input type="file" name="files[]" class="multi file-upload-input" multiple />
                                <span class="file-upload-text"><i class="la la-cloud-upload me-2 fs-18"></i>Drop
                                    files here or click to upload.</span>
                            </div>
                            <!-- file-upload-wrap -->
                        </div>
                    </div>
                    <!-- end col-lg-12 -->
                </div>
            </div>
            <!-- end card-body -->
        </div>
        <!-- end card -->
        <div class="card card-item">
            <div class="card-body">
                <h3 class="fs-22 font-weight-semi-bold pb-2">Video</h3>
                <div class="divider"><span></span></div>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label class="label-text">Video Title</label>
                            <input class="form-control form--control ps-3" type="text" name="text"
                                placeholder="Video title" />
                        </div>
                    </div>
                    <!-- end col-lg-4 -->
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label class="label-text">Video Category</label>
                            <input class="form-control form--control ps-3" type="text" name="text"
                                placeholder="Video category" />
                        </div>
                    </div>
                    <!-- end col-lg-4 -->
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label class="label-text">Video URL</label>
                            <input class="form-control form--control ps-3" type="text" name="text"
                                placeholder="Video URL" />
                        </div>
                    </div>
                    <!-- end col-lg-4 -->
                </div>
            </div>
            <!-- end card-body -->
        </div>
        <!-- end card -->
        <div class="course-submit-btn-box pb-4">
            <button class="btn theme-btn" type="submit">Submit Course</button>
        </div>
    </form>


</div>
@endsection
