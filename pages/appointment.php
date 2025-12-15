<?php
// Check if all necessary parameters are set
if (isset($_GET['doctor_id']) && isset($_GET['date']) && isset($_GET['time'])) {
    $doctorId = $_GET['doctor_id'];
    $date = $_GET['date'];
    $time = $_GET['time'];
} else {
    echo "Required parameters are missing!";
}
?>

<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Application Form</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <style>
        .form-label {
            font-weight: bold;
        }

        .form-section {
            max-width: 600px;
            margin: auto;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .form-control:disabled {
            background-color: #e9ecef;
        }

        .form-control,
        .input-group-text {
            height: 40px;
        }
    </style>
</head>

<body>

    <div class="form-section">
        <form id="appointmentForm" action="../PhpFuncz/CreateAppointment.php" method="POST">
            <div>
                <input type="text" id="doctor_id" name="doctor_id" value="<?= $doctorId; ?>" hidden>
                <input type="date" id="appointment_date" name="appointment_date" value="<?= $date; ?>" hidden>
                <input type="text" id="appointment_time" name="appointment_time" value="<?= $time; ?>" hidden>

            </div>
            <div class="mb-3">
                <label for="registerNo" class="form-label">
                    ဤဆေးရုံတွင်ပြဖူးပါက လူနာအမှတ်ကိုဖြည့်ပေးပါ
                    <span class="text-danger">*</span>
                </label>

                <!-- Radio buttons -->
                <div>
                    <input type="radio" id="visitedYes" name="visited" value="yes" onclick="toggleInput(true);updateFormAction('visited');">
                    <label for="visitedYes">ပြဖူးပါသည်။</label>

                    <input type="radio" id="visitedNo" name="visited" value="no" onclick="toggleInput(false);updateFormAction('new');">
                    <label for="visitedNo">မပြဖူးပါ။</label>
                </div>

                <!-- Hidden input field -->
                <div id="registerNoContainer" style="display: none;">
                    <label for="patient_id" style="margin-top: 10px;">လူနာအမှတ်:
                        <br>ကျေးဇူးပြု၍လူနာမည်နှင့်နိုင်ငံသားမှတ်ပုံတင်အမှတ်၂မျိုးလုံးအားဖြည့်သွင်းပေးပြီးအောက်မှလူနာအမှတ်အတည်ပြုရန်အားနိုပ်ပါ။
                    </label>
                    <input type="text" id="patient_id" name="patient_id" class="form-control" style="width: 300px; margin-top: 10px;">

                    <!-- Confirmation Button -->
                    <div id="confirmationMessage" style="display: none; margin-top: 10px;" class="alert alert-info"></div>
                    <button type="button" onclick="confirmPatientID()" style="margin-top: 10px;">လူနာအမှတ်အတည်ပြုရန်</button>
                </div>
            </div>
            <div class="row">
                <div class="mb-3 col">
                    <label for="name" class="form-label">အမည်<span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>

                <div class="mb-3 col">
                    <label for="fatherName" class="form-label">အဖအမည်</label>
                    <input type="text" name="fatherName" id="fatherName" class="form-control">
                </div>
            </div>
            <div class="row">
                <div class="mb-3 col">
                    <label for="gender" class="form-label">ကျား/မ</label>
                    <select class="form-control" name="gender" id="gender" style="width: 35%;height: 40px;">
                        <option value="ကျား">ကျား</option>
                        <option value="မ">မ</option>
                    </select>
                </div>

                <div class="mb-3 col" style="position: relative;">
                    <label for="hospital_department" class="form-label">ပြလိုသောဌာန<span
                            class="text-danger">*</span></label>
                    <select id="hospital_department" name="hospital_department" class="form-select form-select-sm"
                        aria-label=".form-select-sm example" required style="z-index: 10;">
                        <option selected disabled>ဌာနရွေးရန်</option>
                        <option value="cardiology">Cardiology</option>
                        <option value="dermatology">Dermatology</option>
                        <option value="neurology">Neurology</option>
                        <option value="orthopedics">Orthopedics</option>
                        <option value="pediatrics">Pediatrics</option>
                        <option value="psychiatry">Psychiatry</option>
                        <option value="radiology">Radiology</option>
                        <option value="surgery">Surgery</option>
                        <option value="urology">Urology</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="mb-3 col">
                    <label for="dob" class="form-label">မွေးနေ့<span class="text-danger">*</span></label>
                    <input type="date" name="dob" id="dob" class="form-control" required>
                </div>

                <div class="mb-3 col">
                    <label for="nrcNo" class="form-label">နိုင်ငံသားမှတ်ပုံတင်အမှတ်<span
                            class="text-danger">*</span></label>
                    <div class="input-group">
                        <div id="mmselectcol" class="col-lg">
                            <select style="font-family:Pyidaungsu; 
    border-radius:0.25rem; height:30px;width: 15%;" name="x_nrc1mm" id="nrcmm1"
                                onchange="function changeNRCStateMM(){       
        var selectBox = document.getElementById('nrcmm1');              
        var selectedValue = selectBox.selectedIndex;       
        selectedValue = selectedValue + 1;       
        var selectedId = 'mmstate'+ selectedValue;       
        var tspselect = document.getElementById(selectedId);       
        var mmchild = document.getElementById('mmselectcol').children;       
        for (var i=1;i < 15; i++){       
        mmchild[i].style.display='none';       
        mmchild[i].name='';       
        mmchild[i].id = 'mmstate'+i;       }              
        tspselect.style.height = '30px';       
        tspselect.style.width = '30%';       
        tspselect.style.display = 'inline-flex';       
        tspselect.name = 'x_nrc2mm';       
        tspselect.id = 'nrcmm2';       }
        changeNRCStateMM();  ">
                                <option id="Sname" value="၁">၁</option>
                                <option id="Sname" value="၂">၂</option>
                                <option id="Sname" value="၃">၃</option>
                                <option id="Sname" value="၄">၄</option>
                                <option id="Sname" value="၅">၅</option>
                                <option id="Sname" value="၆">၆</option>
                                <option id="Sname" value="၇">၇</option>
                                <option id="Sname" value="၈">၈</option>
                                <option id="Sname" value="၉">၉</option>
                                <option id="Sname" value="၁၀">၁၀</option>
                                <option id="Sname" value="၁၁">၁၁</option>
                                <option id="Sname" value="၁၂">၁၂</option>
                                <option id="Sname" value="၁၃">၁၃</option>
                                <option id="Sname" value="၁၄">၁၄</option>
                            </select>
                            <select name="x_nrc2mm" onchange="changeNRCStateMM();" id="nrcmm2"
                                style="display:inline-flex;font-family:Pyidaungsu;width:103px;border-radius:0.25rem;height:30px;width:30%;">
                                <option value="အဂယ">အဂယ</option>
                                <option value="ဒဖယ">ဒဖယ</option>
                                <option value="ခဘဒ">ခဘဒ</option>
                                <option value="ခလဖ">ခလဖ</option>
                                <option value="ခဖန">ခဖန</option>
                                <option value="လဂန">လဂန</option>
                                <option value="မကန">မကန</option>
                                <option value="မခဘ">မခဘ</option>
                                <option value="မလန">မလန</option>
                                <option value="မမန">မမန</option>
                                <option value="ပနဒ">ပနဒ</option>
                                <option value="ပတအ">ပတအ</option>
                                <option value="ဖကန">ဖကန</option>
                                <option value="ဆဘန">ဆဘန</option>
                                <option value="ဆဒန">ဆဒန</option>
                                <option value="ဆပဘ">ဆပဘ</option>
                                <option value="တနန">တနန</option>
                                <option value="ရဘယ">ရဘယ</option>
                                <option value="ရကန">ရကန</option>
                                <option value="မကတ">မကတ</option>
                                <option value="ဗမန">ဗမန</option>
                                <option value="မစန">မစန</option>
                                <option value="မညန">မညန</option>
                                <option value="ကမန">ကမန</option>
                                <option value="ဝမန">ဝမန</option>
                                <option value="ဆဘတ">ဆဘတ</option>
                                <option value="ဟပန">ဟပန</option>
                                <option value="နမန">နမန</option>
                                <option value="ရကန">ရကန</option>
                                <option value="ကမတ">ကမတ</option>
                            </select>
                            <select onchange="changeNRCStateMM();" id="mmstate2" style="display:none;">
                                <option value="ဘလခ">ဘလခ</option>
                                <option value="ဒမဆ">ဒမဆ</option>
                                <option value="ဖဆန">ဖဆန</option>
                                <option value="ဖရဆ">ဖရဆ</option>
                                <option value="ရသန">ရသန</option>
                                <option value="လကန">လကန</option>
                            </select>
                            <select onchange=" changeNRCStateMM();" id="mmstate3" style="display:none;">
                                <option value="ဘအန">ဘအန</option>
                                <option value="ဘဂလ">ဘဂလ</option>
                                <option value="ဘသဆ">ဘသဆ</option>
                                <option value="ကဒန">ကဒန</option>
                                <option value="ကကရ">ကကရ</option>
                                <option value="ကမမ">ကမမ</option>
                                <option value="ကဆက">ကဆက</option>
                                <option value="လဘန">လဘန</option>
                                <option value="မဝတ">မဝတ</option>
                                <option value="ပကန">ပကန</option>
                                <option value="ဖအန">ဖအန</option>
                                <option value="စကလ">စကလ</option>
                                <option value="သတက">သတက</option>
                                <option value="ဝလမ">ဝလမ</option>
                                <option value="ရရတ">ရရတ</option>
                                <option value="ကကရ">ကကရ</option>
                                <option value="ဆမန">ဆမန</option>
                            </select>
                            <select onchange=" changeNRCStateMM();" id="mmstate4" style="display:none;">
                                <option value="ဟခန">ဟခန</option>
                                <option value="ထတလ">ထတလ</option>
                                <option value="ကပလ">ကပလ</option>
                                <option value="မတပ">မတပ</option>
                                <option value="ပလဝ">ပလဝ</option>
                                <option value="ဖလန">ဖလန</option>
                                <option value="တဇန">တဇန</option>
                                <option value="ရခဒ">ရခဒ</option>
                                <option value="ရဇန">ရဇန</option>
                                <option value="တတန">တတန</option>
                                <option value="မတန">မတန</option>
                            </select>
                            <select onchange=" changeNRCStateMM();" id="mmstate5" style="display:none;">
                                <option value="အရတ">အရတ</option>
                                <option value="ဗမန">ဗမန</option>
                                <option value="ဘတလ">ဘတလ</option>
                                <option value="ဒဟန">ဒဟန</option>
                                <option value="ဒပယ">ဒပယ</option>
                                <option value="ဟမလ">ဟမလ</option>
                                <option value="ဆမရ">ဆမရ</option>
                                <option value="ထခန">ထခန</option>
                                <option value="ထပခ">ထပခ</option>
                                <option value="ကဘလ">ကဘလ</option>
                                <option value="ကလဝ">ကလဝ</option>
                                <option value="ကမန">ကမန</option>
                                <option value="ကနန">ကနန</option>
                                <option value="ခဥန">ခဥန</option>
                                <option value="ခဥတ">ခဥတ</option>
                                <option value="ခပန">ခပန</option>
                                <option value="ခတန">ခတန</option>
                                <option value="လဟန">လဟန</option>
                                <option value="မပလ">မပလ</option>
                                <option value="နယန">နယန</option>
                                <option value="ပလဘ">ပလဘ</option>
                                <option value="ဆလက">ဆလက</option>
                                <option value="တဆန">တဆန</option>
                                <option value="ဝလန">ဝလန</option>
                                <option value="ဝသန">ဝသန</option>
                                <option value="ယမပ">ယမပ</option>
                                <option value="ရဥန">ရဥန</option>
                                <option value="ရသက">ရသက</option>
                                <option value="ရဘန">ရဘန</option>
                                <option value="မရန">မရန</option>
                                <option value="ကသန">ကသန</option>
                                <option value="စကန">စကန</option>
                                <option value="ကလထ">ကလထ</option>
                                <option value="ကလတ">ကလတ</option>
                                <option value="ပလန">ပလန</option>
                                <option value="မမတ">မမတ</option>
                                <option value="မမန">မမန</option>
                                <option value="တမန">တမန</option>
                                <option value="အတန">အတန</option>
                                <option value="ငဇန">ငဇန</option>
                                <option value="ဖပန">ဖပန</option>
                                <option value="မလန">မလန</option>
                                <option value="ကလန">ကလန</option>
                                <option value="မကန">မကန</option>
                            </select>
                            <select onchange=" changeNRCStateMM();" id="mmstate6" style="display:none;">
                                <option value="ဘပန">ဘပန</option>
                                <option value="ထဝန">ထဝန</option>
                                <option value="ကလအ">ကလအ</option>
                                <option value="ခမက">ခမက</option>
                                <option value="ကရရ">ကရရ</option>
                                <option value="မအရ">မအရ</option>
                                <option value="ပကမ">ပကမ</option>
                                <option value="တနသ">တနသ</option>
                                <option value="တသရ">တသရ</option>
                                <option value="သရခ">သရခ</option>
                                <option value="ရဖန">ရဖန</option>
                                <option value="လလန">လလန</option>
                                <option value="ကစန">ကစန</option>
                                <option value="မမန">မမန</option>
                                <option value="သရခ">သရခ</option>
                                <option value="ကသတ">ကသတ</option>
                                <option value="ကသန">ကသန</option>
                                <option value="ပလန">ပလန</option>
                            </select>
                            <select onchange=" changeNRCStateMM();" id="mmstate7" style="display:none;" name="">
                                <option value="အဖန">အဖန</option>
                                <option value="ဒဥန">ဒဥန</option>
                                <option value="ကပက">ကပက</option>
                                <option value="ကတခ">ကတခ</option>
                                <option value="ကဝန">ကဝန</option>
                                <option value="မညန">မညန</option>
                                <option value="နတလ">နတလ</option>
                                <option value="ညလပ">ညလပ</option>
                                <option value="ပခန">ပခန</option>
                                <option value="ပခတ">ပခတ</option>
                                <option value="ပတလ">ပတလ</option>
                                <option value="ပတဆ">ပတဆ</option>
                                <option value="ပတတ">ပတတ</option>
                                <option value="ဖမန">ဖမန</option>
                                <option value="တငန">တငန</option>
                                <option value="သကန">သကန</option>
                                <option value="သနပ">သနပ</option>
                                <option value="သဝတ">သဝတ</option>
                                <option value="ဝမန">ဝမန</option>
                                <option value="ရတန">ရတန</option>
                                <option value="ရတရ">ရတရ</option>
                                <option value="ဇကန">ဇကန</option>
                                <option value="မလန">မလန</option>
                                <option value="ပမန">ပမန</option>
                                <option value="ဒဥန">ဒဥန</option>
                                <option value="ပတန">ပတန</option>
                                <option value="ထတပ">ထတပ</option>
                                <option value="ရတရ">ရတရ</option>
                                <option value="ရကန">ရကန</option>
                                <option value="ကကန">ကကန</option>
                                <option value="လပတ">လပတ</option>
                                <option value="အတန">အတန</option>
                            </select>
                            <select onchange=" changeNRCStateMM();" id="mmstate8" style="display:none;" name="">
                                <option value="ဂဂန">ဂဂန</option>
                                <option value="ထလန">ထလန</option>
                                <option value="ခမန">ခမန</option>
                                <option value="နမန">နမန</option>
                                <option value="ငဖန">ငဖန</option>
                                <option value="ပခက">ပခက</option>
                                <option value="ပဖန">ပဖန</option>
                                <option value="စလန">စလန</option>
                                <option value="ဆမန">ဆမန</option>
                                <option value="ဆပဝ">ဆပဝ</option>
                                <option value="ဆဖန">ဆဖန</option>
                                <option value="စတရ">စတရ</option>
                                <option value="တတက">တတက</option>
                                <option value="သရန">သရန</option>
                                <option value="ရနခ">ရနခ</option>
                                <option value="ရစက">ရစက</option>
                                <option value="အလန">အလန</option>
                                <option value="မကန">မကန</option>
                                <option value="မထန">မထန</option>
                                <option value="ကမန">ကမန</option>
                                <option value="မလန">မလန</option>
                                <option value="မမန">မမန</option>
                                <option value="ပမန">ပမန</option>
                                <option value="မသန">မသန</option>
                                <option value="မတန">မတန</option>
                                <option value="မဘန">မဘန</option>
                                <option value="ကထန">ကထန</option>
                            </select>
                            <select onchange=" changeNRCStateMM();" id="mmstate9" style="display:none;" name="">
                                <option value="အမရ">အမရ</option>
                                <option value="အမဇ">အမဇ</option>
                                <option value="ဥတသ">ဥတသ</option>
                                <option value="ဒခသ">ဒခသ</option>
                                <option value="ကပတ">ကပတ</option>
                                <option value="ကဆန">ကဆန</option>
                                <option value="ခအဇ">ခအဇ</option>
                                <option value="ခမစ">ခမစ</option>
                                <option value="လဝန">လဝန</option>
                                <option value="မဟမ">မဟမ</option>
                                <option value="မထလ">မထလ</option>
                                <option value="မနမ">မနမ</option>
                                <option value="မနတ">မနတ</option>
                                <option value="မတရ">မတရ</option>
                                <option value="မသန">မသန</option>
                                <option value="မရမ">မရမ</option>
                                <option value="နထက">နထက</option>
                                <option value="ငသရ">ငသရ</option>
                                <option value="ငဇန">ငဇန</option>
                                <option value="ညဥန">ညဥန</option>
                                <option value="ပဘန">ပဘန</option>
                                <option value="ပဗသ">ပဗသ</option>
                                <option value="ပကခ">ပကခ</option>
                                <option value="ပဥလ">ပဥလ</option>
                                <option value="ပသက">ပသက</option>
                                <option value="စကတ">စကတ</option>
                                <option value="တကတ">တကတ</option>
                                <option value="တတဥ">တတဥ</option>
                                <option value="တသန">တသန</option>
                                <option value="သပက">သပက</option>
                                <option value="သစန">သစန</option>
                                <option value="ဝတန">ဝတန</option>
                                <option value="ရမသ">ရမသ</option>
                                <option value="ဇဗသ">ဇဗသ</option>
                                <option value="ဇယသ">ဇယသ</option>
                                <option value="ပမန">ပမန</option>
                                <option value="စကန">စကန</option>
                                <option value="ညဥန">ညဥန</option>
                                <option value="မခန">မခန</option>
                                <option value="အမရ">အမရ</option>
                                <option value="မလန">မလန</option>
                                <option value="တကန">တကန</option>
                                <option value="ကဆန">ကဆန</option>
                                <option value="ရမသ">ရမသ</option>
                                <option value="ကပတ">ကပတ</option>
                                <option value="မခန">မခန</option>
                                <option value="ငသရ">ငသရ</option>
                                <option value="မတရ">မတရ</option>
                                <option value="ပဥလ">ပဥလ</option>
                                <option value="တသန">တသန</option>
                                <option value="မမန">မမန</option>
                                <option value="သသန">သသန</option>
                                <option value="မရတ">မရတ</option>
                                <option value="ကပတ">ကပတ</option>
                                <option value="ဇဗသ">ဇဗသ</option>
                                <option value="ပမန">ပမန</option>
                                <option value="မကန">မကန</option>
                                <option value="ခအဇ">ခအဇ</option>
                                <option value="သစန">သစန</option>
                                <option value="တတဥ">တတဥ</option>
                                <option value="ဥတသ">ဥတသ</option>
                                <option value="အမရ">အမရ</option>
                                <option value="ပသက">ပသက</option>
                                <option value="ကမန">ကမန</option>
                                <option value="ဥသတ">ဥသတ</option>
                            </select>
                            <select onchange=" changeNRCStateMM();" id="mmstate10" style="display:none;" name="">
                                <option value="ဘလန">ဘလန</option>
                                <option value="ကထန">ကထန</option>
                                <option value="ကခမ">ကခမ</option>
                                <option value="ခဆန">ခဆန</option>
                                <option value="ခဇန">ခဇန</option>
                                <option value="မဒန">မဒန</option>
                                <option value="မလမ">မလမ</option>
                                <option value="ပမန">ပမန</option>
                                <option value="သထန">သထန</option>
                                <option value="သဖရ">သဖရ</option>
                                <option value="ရမန">ရမန</option>
                                <option value="ရမန">ရမန</option>
                                <option value="သဖရ">သဖရ</option>
                                <option value="မဒန">မဒန</option>
                                <option value="ခဇန">ခဇန</option>
                                <option value="လမန">လမန</option>
                                <option value="ကမရ">ကမရ</option>
                            </select>
                            <select onchange=" changeNRCStateMM();" id="mmstate11" style="display:none;" name="">
                                <option value="ဘသတ">ဘသတ</option>
                                <option value="ဂမန">ဂမန</option>
                                <option value="ကဖန">ကဖန</option>
                                <option value="မအတ">မအတ</option>
                                <option value="မဥန">မဥန</option>
                                <option value="ပဏက">ပဏက</option>
                                <option value="ပဏတ">ပဏတ</option>
                                <option value="စတန">စတန</option>
                                <option value="တပဝ">တပဝ</option>
                                <option value="သတန">သတန</option>
                                <option value="ရဗန">ရဗန</option>
                                <option value="ရသတ">ရသတ</option>
                                <option value="မတန">မတန</option>
                                <option value="ကတန">ကတန</option>
                                <option value="မဥန">မဥန</option>
                                <option value="ပတန">ပတန</option>
                                <option value="ရသတ">ရသတ</option>
                                <option value="ရဗန">ရဗန</option>
                                <option value="ကဖန">ကဖန</option>
                                <option value="အမန">အမန</option>
                                <option value="တကန">တကန</option>
                                <option value="မပန">မပန</option>
                                <option value="မပန">မပန</option>
                                <option value="မပတ">မပတ</option>
                                <option value="လကန">လကန</option>
                                <option value="ကတလ">ကတလ</option>
                                <option value="ကတန">ကတန</option>
                                <option value="ကတန">ကတန</option>
                                <option value="မအန">မအန</option>
                                <option value="ရဘန">ရဘန</option>
                            </select>
                            <select onchange=" changeNRCStateMM();" id="mmstate12" style="display:none;" name="">
                                <option value="အလန">အလန</option>
                                <option value="အစန">အစန</option>
                                <option value="ဗဟန">ဗဟန</option>
                                <option value="ဗတထ">ဗတထ</option>
                                <option value="ဒဂမ">ဒဂမ</option>
                                <option value="ဒဂန">ဒဂန</option>
                                <option value="ဒဂဆ">ဒဂဆ</option>
                                <option value="ဒဂတ">ဒဂတ</option>
                                <option value="ဒဂရ">ဒဂရ</option>
                                <option value="ဒလန">ဒလန</option>
                                <option value="ဒပန">ဒပန</option>
                                <option value="ထတပ">ထတပ</option>
                                <option value="ကကက">ကကက</option>
                                <option value="ကခက">ကခက</option>
                                <option value="ကမတ">ကမတ</option>
                                <option value="ကမရ">ကမရ</option>
                                <option value="ခရန">ခရန</option>
                                <option value="လမတ">လမတ</option>
                                <option value="လသန">လသန</option>
                                <option value="လသရ">လသရ</option>
                                <option value="မဂဒ">မဂဒ</option>
                                <option value="မဂတ">မဂတ</option>
                                <option value="မရက">မရက</option>
                                <option value="ဥကမ">ဥကမ</option>
                                <option value="ဥကတ">ဥကတ</option>
                                <option value="ပဘတ">ပဘတ</option>
                                <option value="ပဇတ">ပဇတ</option>
                                <option value="ဆကခ">ဆကခ</option>
                                <option value="စကန">စကန</option>
                                <option value="စခန">စခန</option>
                                <option value="တမန">တမန</option>
                                <option value="တတထ">တတထ</option>
                                <option value="သဃက">သဃက</option>
                                <option value="သကတ">သကတ</option>
                                <option value="သခန">သခန</option>
                                <option value="သလန">သလန</option>
                                <option value="ရပသ">ရပသ</option>
                                <option value="လမတ">လမတ</option>
                                <option value="လမန">လမန</option>
                                <option value="တကန">တကန</option>
                                <option value="ဒဂရ">ဒဂရ</option>
                                <option value="ဥကတ">ဥကတ</option>
                                <option value="လကန">လကန</option>
                                <option value="ကမန">ကမန</option>
                                <option value="ကတန">ကတန</option>
                                <option value="လမန">လမန</option>
                                <option value="မရက">မရက</option>
                                <option value="ဆကခ">ဆကခ</option>
                                <option value="ဥကမ">ဥကမ</option>
                                <option value="မဘန">မဘန</option>
                                <option value="ရပသ">ရပသ</option>
                                <option value="အစန">အစန</option>
                                <option value="လကန">လကန</option>
                                <option value="ရကန">ရကန</option>
                                <option value="မဂဒ">မဂဒ</option>
                                <option value="မရက">မရက</option>
                                <option value="မရက">မရက</option>
                                <option value="မရက">မရက</option>
                                <option value="ကမရ">ကမရ</option>
                                <option value="ခရန">ခရန</option>
                                <option value="လသယ">လသယ</option>
                                <option value="ဒဂဆ">ဒဂဆ</option>
                                <option value="ကတတ">ကတတ</option>
                                <option value="ရကန">ရကန</option>
                                <option value="လယရ">လယရ</option>
                                <option value="တတန">တတန</option>
                                <option value="မဘန">မဘန</option>
                            </select>
                            <select onchange=" changeNRCStateMM();" id="mmstate13" style="display:none;" name="">
                                <option value="အပန">အပန</option>
                                <option value="အတန">အတန</option>
                                <option value="အသယ">အသယ</option>
                                <option value="ဟဟန">ဟဟန</option>
                                <option value="ဟမန">ဟမန</option>
                                <option value="ဟပန">ဟပန</option>
                                <option value="ဟပတ">ဟပတ</option>
                                <option value="ကဟန">ကဟန</option>
                                <option value="ကလဒ">ကလဒ</option>
                                <option value="ကလထ">ကလထ</option>
                                <option value="ကလတ">ကလတ</option>
                                <option value="ကတလ">ကတလ</option>
                                <option value="ကတန">ကတန</option>
                                <option value="ကတတ">ကတတ</option>
                                <option value="ကသန">ကသန</option>
                                <option value="ခလန">ခလန</option>
                                <option value="ခရဟ">ခရဟ</option>
                                <option value="လကန">လကန</option>
                                <option value="လခန">လခန</option>
                                <option value="လခတ">လခတ</option>
                                <option value="လလန">လလန</option>
                                <option value="လရန">လရန</option>
                                <option value="မဘန">မဘန</option>
                                <option value="မဟရ">မဟရ</option>
                                <option value="မထန">မထန</option>
                                <option value="မထတ">မထတ</option>
                                <option value="မကတ">မကတ</option>
                                <option value="မခန">မခန</option>
                                <option value="မခတ">မခတ</option>
                                <option value="မလတ">မလတ</option>
                                <option value="မမထ">မမထ</option>
                                <option value="မမတ">မမတ</option>
                                <option value="မနန">မနန</option>
                                <option value="မငန">မငန</option>
                                <option value="မပန">မပန</option>
                                <option value="မပတ">မပတ</option>
                                <option value="မဖန">မဖန</option>
                                <option value="မဖတ">မဖတ</option>
                                <option value="မရတ">မရတ</option>
                                <option value="မဆန">မဆန</option>
                                <option value="မစတ">မစတ</option>
                                <option value="မဆတ">မဆတ</option>
                                <option value="မတတ">မတတ</option>
                                <option value="မယထ">မယထ</option>
                                <option value="မရန">မရန</option>
                                <option value="မယတ">မယတ</option>
                                <option value="နဆန">နဆန</option>
                                <option value="နခန">နခန</option>
                                <option value="နခတ">နခတ</option>
                                <option value="နမတ">နမတ</option>
                                <option value="နဖန">နဖန</option>
                                <option value="နစန">နစန</option>
                                <option value="နတရ">နတရ</option>
                                <option value="ညရန">ညရန</option>
                                <option value="ပလန">ပလန</option>
                                <option value="ပလတ">ပလတ</option>
                                <option value="ပပက">ပပက</option>
                                <option value="ပဆန">ပဆန</option>
                                <option value="ပဆတ">ပဆတ</option>
                                <option value="ပတယ">ပတယ</option>
                                <option value="ပဝန">ပဝန</option>
                                <option value="ဖခန">ဖခန</option>
                                <option value="ဆဆန">ဆဆန</option>
                                <option value="တကန">တကန</option>
                                <option value="တခလ">တခလ</option>
                                <option value="တလန">တလန</option>
                                <option value="တမည">တမည</option>
                                <option value="တတန">တတန</option>
                                <option value="တယန">တယန</option>
                                <option value="သနန">သနန</option>
                                <option value="ရငန">ရငန</option>
                                <option value="ရညန">ရညန</option>
                                <option value="ရစန">ရစန</option>
                                <option value="ကမန">ကမန</option>
                                <option value="လရန">လရန</option>
                                <option value="ကလန">ကလန</option>
                                <option value="ညရန">ညရန</option>
                                <option value="ကခန">ကခန</option>
                                <option value="သပန">သပန</option>
                                <option value="လရန">လရန</option>
                                <option value="တကန">တကန</option>
                                <option value="ဆဆန">ဆဆန</option>
                                <option value="အစန">အစန</option>
                                <option value="မကန">မကန</option>
                            </select>
                            <select onchange=" changeNRCStateMM();" id="mmstate14" style="display:none;" name="">
                                <option value="အဂပ">အဂပ</option>
                                <option value="အမန">အမန</option>
                                <option value="အမတ">အမတ</option>
                                <option value="ဘကလ">ဘကလ</option>
                                <option value="ဒဒရ">ဒဒရ</option>
                                <option value="ဓနဖ">ဓနဖ</option>
                                <option value="ဟကက">ဟကက</option>
                                <option value="ဟသတ">ဟသတ</option>
                                <option value="ကကထ">ကကထ</option>
                                <option value="ကကန">ကကန</option>
                                <option value="ကခန">ကခန</option>
                                <option value="ကလန">ကလန</option>
                                <option value="ကပန">ကပန</option>
                                <option value="လမန">လမန</option>
                                <option value="လပတ">လပတ</option>
                                <option value="မအန">မအန</option>
                                <option value="မအပ">မအပ</option>
                                <option value="မမက">မမက</option>
                                <option value="ငပတ">ငပတ</option>
                                <option value="ငဆန">ငဆန</option>
                                <option value="ငသခ">ငသခ</option>
                                <option value="ငရက">ငရက</option>
                                <option value="ညတန">ညတန</option>
                                <option value="ပစလ">ပစလ</option>
                                <option value="ပတန">ပတန</option>
                                <option value="ပသအ">ပသအ</option>
                                <option value="ပသန">ပသန</option>
                                <option value="ပသရ">ပသရ</option>
                                <option value="ဖပန">ဖပန</option>
                                <option value="သပန">သပန</option>
                                <option value="ဝခမ">ဝခမ</option>
                                <option value="ယသရ">ယသရ</option>
                                <option value="ဇလန">ဇလန</option>
                                <option value="မမန">မမန</option>
                                <option value="ရကန">ရကန</option>
                                <option value="ဒဒရ">ဒဒရ</option>
                                <option value="ပသရ">ပသရ</option>
                                <option value="မမန">မမန</option>
                                <option value="ဒနဖ">ဒနဖ</option>
                                <option value="မမန">မမန</option>
                                <option value="ဖပန">ဖပန</option>
                                <option value="ငရက">ငရက</option>
                            </select>
                            <select class="o_website_form_input" id="nrcmm3" name="x_nrc3mm"
                                style="font-family:pyidaungsu; border-radius:0.25rem; height:30px;width: 15%;">
                                <option id="နိုင်">နိုင်</option>
                                <option id="ဧည့်">ဧည့်</option>
                                <option id="ပြု">ပြု</option>
                            </select>
                            <input class="o_website_form_input" id="nrcmm4" maxlength="6"
                                name="x_nrc4mm" required="" style="width: 35%; 
    font-family: Pyidaungsu; line-height: 27px; border: 1px solid red; border-radius: 0.25rem;" type="text">
                        </div>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="full_address" class="form-label">နေရပ်လိပ်စာ</label>
                <input type="text" name="full_address" id="full_address" class="form-control" required
                    style="min-height: 100px;">
            </div>

            <div class="mb-3">
                <label for="phone_number" class="form-label">ဖုန်းနံပါတ်<span class="text-danger">*</span></label>
                <input type="text" id="phone_number" name="phone_number" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="sign" class="form-label"> ရောဂါလက္ခဏာ<span class="text-danger">*</span></label>
                <input type="text" id="symptoms" name="symptoms" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary mt-4 w-100">Submit</button>
            <!-- Add a submit button if needed -->
        </form>
    </div>
    <script>
        // Function to handle the AJAX request
        function confirmPatientID() {
            // Get values from the form fields
            const doctorId = document.getElementById('doctor_id').value;
            const date = document.getElementById('appointment_date').value;
            const time = document.getElementById('appointment_time').value;
            const patientID = document.getElementById('patient_id').value;
            const nrcSection1 = document.getElementById('nrcmm1').value;
            const nrcSection2 = document.getElementById('nrcmm2').value;
            const nrcSection3 = document.getElementById('nrcmm3').value;
            const nrcSection4 = document.getElementById('nrcmm4').value;
            const name = document.getElementById('name')
            const fatherName = document.getElementById('fatherName');
            const gender = document.getElementById('gender');
            const hospital_department = document.getElementById('hospital_department');
            const dob = document.getElementById('dob');
            const full_address = document.getElementById('full_address');
            const phone_number = document.getElementById('phone_number');
            const symptoms = document.getElementById('symptoms');

            // Combine NRC sections into a full NRC number
            const nrcNumber = `${nrcSection1}/${nrcSection2}(${nrcSection3})${nrcSection4}`;

            // Get the confirmation message container
            const confirmationMessage = document.getElementById('confirmationMessage');

            // Check if patient ID and NRC number are provided
            if (!patientID || !nrcNumber) {
                confirmationMessage.style.display = 'block';
                confirmationMessage.innerText = 'ကျေးဇူးပြု၍လူနာမည်နှင့်နိုင်ငံသားမှတ်ပုံတင်အမှတ်၂မျိုးလုံးအားဖြည့်သွင်းပေးပါ။';
                return;
            }

            // Initialize AJAX request
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '../PhpFuncz/check_patient.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText);

                    // If patient ID and NRC are valid and found
                    if (response.status === 'success') {
                        // Display the patient and appointment details in the confirmation message
                        const patient = response.patient;
                        const appointment = response.appointment;

                        confirmationMessage.style.display = 'hidden';
                        confirmationMessage.innerText = ``;
                        name.value = `${patient.name}`;
                        fatherName.value = `${patient.father_name}`;
                        gender.value = `${patient.gender}`;
                        hospital_department.value = `${appointment.hospital_department}`;
                        dob.value = `${patient.date_of_birth}`;
                        full_address.value = `${patient.full_address}`;
                        phone_number.value = `${patient.phone_number}`;
                        symptoms.value = `${appointment.symptoms}`;
                    } else {
                        // If there was an error, display the error message
                        confirmationMessage.style.display = 'block';
                        confirmationMessage.innerText = response.message;
                    }
                }
            };

            // Send the POST request with the necessary data
            xhr.send(`patient_id=${encodeURIComponent(patientID)}
        &nrc_number=${encodeURIComponent(nrcNumber)}
        &doctorId=${encodeURIComponent(doctorId)}
        &date=${encodeURIComponent(date)}
        &time=${encodeURIComponent(time)}`);
        }
    </script>
    <script>
        function toggleInput(show) {
            const inputContainer = document.getElementById("registerNoContainer");
            inputContainer.style.display = show ? "block" : "none";
        }

        function updateFormAction(type) {
            const form = document.getElementById('appointmentForm');
            if (type === 'visited') {
                form.action = '../PhpFuncz/VisitedAppointment.php'; // Use a specific file if visited
            } else {
                form.action = '../PhpFuncz/CreateAppointment.php'; // Default action if not visited
            }
        }
    </script>
    <script src="../js/bootstrap.bundle.min.js"></script>
</body>

</html>