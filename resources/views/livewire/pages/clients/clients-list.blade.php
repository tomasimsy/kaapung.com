<div class="container-fluid bg-light">
    <div class="container py-5 ">
        <div class="row py-3 ">
            <div class="col-12 ps-md-0 text-uppercase">
                <h5>Charlotte</h5>
                <h2 class=" fw-bold"> Neigborhoods and Companies</h2>
            </div>
        </div>
        <div class="row ">
            <div class="col-md-2 bg-primary" style="background-color: #fcf95a;">
                {{-- city neighborhood list --}}
                <ul class="list-unstyled fw-bolder text-uppercase">
                    <li class="py-3 border-top border-bottom border-dotted">Ballantyne</li>
                    <li class="py-3 border-top border-bottom border-dotted">Dilworth</li>
                    <li class="py-3 border-top border-bottom border-dotted">Elizabeth</li>
                    <li class="py-3 border-top border-bottom border-dotted">Myers Park</li>
                    <li class="py-3 border-top border-bottom border-dotted">NoDa (North Davidson)</li>
                    <li class="py-3 border-top border-bottom border-dotted">Plaza Midwood</li>
                    <li class="py-3 border-top border-bottom border-dotted">South End</li>
                    <li class="py-3 border-top border-bottom border-dotted">Uptown (Center City)</li>
                  </ul>
            </div>
            <div class="col-md-10 align-items-between ">
                <div class="row pe-2">
                    {{-- big image area  --}}
                    <div class="col-md-8 ">
                        <img class="card-img-top" src="assets/images/charlotte.jpg"
                                    alt="Card image cap">
                    </div>
                    {{-- text area  --}}
                    <div class="col-md-4 py-5 px-3 align-items-center bg-secondary text-white">
                        <h5>{{ $city }}</h5>
                        <h2 class="text-capitalize fw-bolder ">We are proud to be your local commercial roofing contractor</h2>
                        <p style="font-weight: 100; font-size:12pt;">
                            As a family-owned and operated business based locally in Charlotte,
                            we bring an unparalleled level of quality, attention to detail,
                            and service to your commercial and industrial roofing projec</p>
                    </div>
                </div>

                {{-- companies we work with  --}}
                <div class="row d-flex justify-content-between text-uppercase">
                    <div class="col-md-3  mt-2    text-white">
                        <h2 class="fw-bolder  bg-secondary py-5 ps-2" >companies <br> we work with</h2>
                    </div>
                    <div class="col-md-2  mt-2 ">
                        <img class="card-img-top" src="assets/images/hotel_roof.jpg"
                                    alt="Card image cap" >
                        <p class="mt-2 fw-bolder">Commercial Realestate</p>
                    </div>
                    <div class="col-md-2 mt-2">
                        <img class="card-img-top" src="assets/images/flat_roof.jpg"
                                    alt="Card image cap">
                        <p class="mt-2 fw-bolder">Industrials</p>
                    </div>
                    <div class="col-md-2 mt-2">
                        <img class="card-img-top" src="assets/images/industrial_roofs.jpg"
                                    alt="Card image cap">
                        <p class="mt-2 fw-bolder">Food Chains</p>

                    </div>
                    <div class="col-md-2 mt-2">
                        <img class="card-img-top" src="assets/images/realestate_roof.jpg"
                                    alt="Card image cap">
                        <p class="mt-2 fw-bolder">Hotels & Apartments</p>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
