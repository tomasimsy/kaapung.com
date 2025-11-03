 
<div>
    @foreach ($data as $images)
    <div class="header">
        <div class="columnA">
            <strong>{{ $images->customer_name }}</strong><br>
            {{ $images->address_street }}<br>
            {{ $images->city_state_zip }}<br>
            Date proposal: {{ $images->proposal_date }}
        </p>
        {{-- Contract #: <a href="{{ route('file_number', ['file_number' => $images->file_number]) }}">{{ $images->file_number }}</a></p> --}}
        ID #: {{ $images->id }}</p>
        </div>

        <div class="columnB">
            <strong><a href="{{ route('home') }}">One Square Roofing LLC</a></strong>
            <p>Khanh: (336) 450-6140<br></p>
            <p>Yeremy (704) 953-3869</p>
            <p>OneSquareRoof@gmail.com</p>
        </div>
    </div>
 
    <div class="content-wrapper">
        <div class="body-content">
            <div class="body-columnA">
                <span class="before">Before</span>
                <span class="after">After</span>
                <table>
                    <tr>
                        <td>
                            @if ($images->image_1) <img src="{{ $images->image_1 }}" alt="Image 1"> @endif
                        </td>
                        <td>
                            @if ($images->image_2) <img src="{{ $images->image_2 }}" alt="Image 1"> @endif
                        </td>
                    </tr>
                    <tr>
                        <td>
                            @if ($images->image_3) <img src="{{ $images->image_3 }}" alt="Image 1"> @endif
                        </td>
                        <td>
                            @if ($images->image_4) <img src="{{ $images->image_4 }}" alt="Image 1"> @endif
                        </td>
                    <tr>
                        <td>
                            @if ($images->image_5) <img src="{{ $images->image_5 }}" alt="Image 1"> @endif
                        </td>
                        <td>
                            @if ($images->image_6) <img src="{{ $images->image_6 }}" alt="Image 1"> @endif
                        </td>
                        
                    </tr>
                    <tr>
                        <td>
                            @if ($images->image_7) <img src="{{ $images->image_7 }}" alt="Image 1"> @endif
                        </td>
                        <td>
                            @if ($images->image_8) <img src="{{ $images->image_8 }}" alt="Image 1"> @endif
                        </td>
                        
                    </tr>
                </table>
            </div>
            <div class="body-columnB">
                <strong>Job Description</strong>
                <p>
                    <p>{{ $images->job_description }} </p>
                 </p>
                <strong>Job Correction</strong>
                <p>
                     {{ $images->job_correction }}
                </p>
                <br>
                <br>
                <strong>Estimte: ${{ number_format($images->estimate, 2) }}</strong>
                <br>
                <strong>Total: ${{ number_format($images->total, 2) }}</strong>
            </div>
        </div>
    </div>

    <div class="footer">
        {{-- <div class="signature-line">Signature</div>
        <div class="date-line">Date</div> --}}
        <div class="signa ture-line" style="text-align: center">One Square Roof LLC</div>

    </div>
    <div class="page-break"></div>

     @endforeach

 
    <div class="container">
        <div class="header">
            <div class="columnA">
                <strong>{{ $data->first()->customer_name }}</strong><br>
                {{ $data->first()->address_street }}<br>
                {{ $images->city_state_zip }}<br>
                Date proposal: {{ $data->first()->proposal_date }}
            </p>
            {{-- Contract #: <a href="{{ route('file_number', ['file_number' => $images->file_number]) }}">{{ $images->file_number }}</a></p> --}}
            ID #: {{ $data->first()->id }}</p>
            </div>
    
            <div class="columnB">
                <strong><a href="{{ route('home') }}">One Square Roofing LLC</a></strong>
                <p>Khanh: (336) 450-6140<br></p>
                <p>Yeremy (704) 953-3869</p>
                <p>OneSquareRoof@gmail.com</p>
            </div>
        </div>
        <div class="agreement">
            <br>
            <br>
            <br>
            <h4>Verify</h4>
            <p>This total reflects the cost if the proposal is approved in its entirety. If not approving all listed items,
                please enter a check mark in the corresponding boxes and manually fill in the total dollar amount on
                this line.
            </p>

            <h4>Term and Condition</h4>
            <p> By engaging OneSquare Roofing LLC for commercial roof repair
                services, you agree to the following terms: All repairs performed by OneSquare Roofing
                LLC come with a one-year warranty covering workmanship and materials, provided any
                issues are reported promptly and are not caused by external factors, misuse, or neglect.
                Payment for services rendered is due within 30 days of receiving the invoice. No deposit
                is required prior to the commencement of work. OneSquare Roofing LLC reserves the
                right to pursue late payments, including applying interest charges or initiating collection
                efforts, for invoices not settled within the agreed 30-day period. By proceeding with our
                services, you acknowledge and accept these terms.
            </p>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <div class="signature-line"><strong>Total Cost: ${{ number_format($images->total, 2) }}</strong></div>
            <br>
             
            <div class="container">

                <div class="signature-date-container"
                    style="display: flex; align-items: flex-start; justify-content: space-between; width: 100%; max-width: 900px; margin-top: 10px;">
                    <div class="signature" style="position: relative; width: 100%; max-width: 600px;">
                        @if (!empty($signaturePath))
                            <img id="signature-img" src="{{ $signaturePath }}" alt="Signature"
                                style="width: 48%; height: 80px; display: block; ">
                        @else
                            <img id="signature-img" src="" alt="Sign here..."
                                style="width: 300; height: 100px; display: block; border-bottom: 1px solid;">
                        @endif
    
                        <canvas id="signature-pad" class="signature-pad"
                            style=" position: absolute; top: 0; left: 0; width: 50%; height: 100px; border-bottom: solid; background-color:blue;"></canvas>
    
                        <form id="signature-form" action="{{ route('updateTemp', ['id' => $images->id]) }}" method="POST"
                            style="position: absolute; bottom: 0px; left: 60%; transform: translateX(-50%);">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="signature" id="signature">
                            <button type="submit"  >Save Signature</button>
                        </form>
                        <br>
                        <br>
                        <button id="clear-signature">Clear Signature</button>
                    </div>
                    <div id="current-date" class="date" style="margin-left: 20px;">
                        Date
                    </div>
                </div>
            </div>
            <div style="text-align: center; font-size: 12px; line-height: 1.2; margin-top: 20px;">
                <p>Please sign, date, then scan and email or text to:</p>
                <p>Khanh (336) 450-6140</p>
                <p>Yeremy (704) 953-3869</p>
                <p>OneSquareRoof@gmail.com</p>
            </div>
        </aside>
    
 
    
       
        </div>
         {{-- <div class="footer">
            <div class="signa ture-line" style="text-align: center">One Square Roof LLC</div>
         </div> --}}

         {{-- Signature --}}
    
    </div>



     <!-- //Save and draw signature pad -->
 
</div>
 
