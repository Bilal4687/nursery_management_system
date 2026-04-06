<?php
require '../../../config/database.php';

// Retrieve the job ID from the AJAX request
$jobId = $_GET['id'];

// Perform the necessary database query to fetch job details
$sql = "SELECT j.job_id, j.job_title, j.service,j.size,j.quantity,c.Phone,c.Business_Name,c.Contact_Person,c.Email as client_email , u.username ,u.avatar,u.username AS assigned_to, v.name AS vendor_name, j.start_date, j.end_date, j.job_status, j.job_path, j.bill_amount, j.billing_mode, j.bill_number, j.billing_status, j.collection, j.remarks
        FROM jobs AS j
        LEFT JOIN users AS u ON j.assigned_to = u.user_id
        LEFT JOIN clients AS c ON j.client_id = c.client_id
        LEFT JOIN vendors AS v ON j.vendor_id = v.vendor_id
        WHERE j.job_id = $jobId";





$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
}

// Generate the HTML for the job card



$statusClass = ''; // Initialize the status class

// Check the job status and set the corresponding status class
switch ($row['job_status']) {
    case 'Done':
        $statusClass = 'Done-status';
        break;
    case 'InProgress':
        $statusClass = 'In-Progress-status';
        break;
    case 'Pending':
        $statusClass = 'Pending-status';
        break;
    case 'Hold':
        $statusClass = 'Hold-status';
        break;
    case 'Overdue':
        $statusClass = 'Overdue-status';
        break;
    default:
        // Handle other status values here, if needed
        break;
}









$html = '<div class="row">

        <div class="col-md-12  p-0">
                <div class="card collapsed-card card-outline card-secondary">
                  
                     <div class="card-header">
                    <h3 class="card-title"><i class="nav-icon  fa fa-tasks m-1"></i> <b>Client Details</b> </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                    <div class="card-body">
                    <ul class="list-group list-group-unbordered mb-3">

                        <li class="list-group-item">
                        <b>Client:</b> <a class="float-right text-dark">' . $row['Business_Name'] . '</a>
                    </li>
                     <li class="list-group-item">
                        <b>Contact Person:</b> <a class="float-right text-dark">' . $row['Contact_Person'] . '</a>
                    </li>
                    <li class="list-group-item">
                    <b>Contact No:</b> <a class="float-right text-dark">' . $row['Phone'] . '</a>
                </li>
                <li class="list-group-item">
                <b>Email:</b> <a class="float-right text-dark">' . $row['client_email'] . '</a>
            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-12 p-0">
                <div class="card card-secondary card-outline p-0">
                <div class="card-header">
                        <span><b>Job Details</b></span>
                          
                        <div class="card-tools">
                       
                         <span class="badge ' . $statusClass . '">' . $row['job_status'] . '</span>
                        </div>
                    </div>
                    <div class="card-body box-profile">
                        <div class="row">
                            <div class="col-md-12">
                                <ul class="list-group list-group-unbordered mb-3">
                                   <li class="list-group-item">
                                        <b>Job Id:</b> <a class="float-right text-dark">' . $row['job_id'] . '</a>
                                    </li>
                                   
                                    <li class="list-group-item">
                                        <b>Job Title:</b> <a class="float-right text-dark">' . $row['job_title'] . '</a>
                                    </li>
                                     <li class="list-group-item">
                                        <b>Start Date:</b> <a class="float-right text-dark">' . date('d-M-Y', strtotime($row['start_date'])) . '</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b>End Date:</b> <a class="float-right text-dark">' . date('d-M-Y', strtotime($row['end_date'])) . '</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Job Service:</b> <a class="float-right text-dark">' . $row['service'] . '</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Size :</b> <a class="float-right text-dark">' . $row['size'] . '</a>
                                    </li>
                                     <li class="list-group-item">
                                        <b>Quantity :</b> <a class="float-right text-dark">' . $row['quantity'] . '</a>
                                    </li>
                                                                         <li class="list-group-item">
                                        <b>Assigned To :</b> <a class="float-right text-dark">' . $row['username'] . '</a>
                                    </li>
                                   
                                     <li class="list-group-item">
                                        <b>Vendor :</b> <a class="float-right text-dark">' . $row['vendor_name'] . '</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Job Path :</b> <a class="float-right text-dark">' . $row['job_path'] . '</a>
                                    </li>

                                </ul>
                            </div>
                            
                             <div class="col-md-12">
                                <ul class="list-group list-group-unbordered mb-3">
                                      
                                    </li>
                                         <li class="list-group-item">
                                         <b>Remarks :</b> <a class="float-right text-dark">' . $row['remarks'] . '</a> 
                                    </li>
                                </ul>
                                
                            </div>
                           
                        </div>
                    </div>
                     
                    
                </div>
            </div></div>
            <div class="col-md-12  p-0">
                <div class="card collapsed-card card-outline card-secondary">
                  
                     <div class="card-header">
                    <h3 class="card-title"><i class="nav-icon  fa fa-tasks m-1"></i> <b>Billing Details</b> </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                    <div class="card-body">
                    <ul class="list-group list-group-unbordered mb-3">
   <li class="list-group-item">
                                         <b>Bill Amount :</b> <a class="float-right text-dark">' . $row['bill_amount'] . '</a> 
                                    </li>
                                     </li>
                                         <li class="list-group-item">
                                         <b>Billing Mode :</b> <a class="float-right text-dark">' . $row['billing_mode'] . '</a> 
                                        </li>
                                      </li>
                                         <li class="list-group-item">
                                         <b>Bill Number :</b> <a class="float-right text-dark">' . $row['bill_number'] . '</a> 
                                    </li>
                                       </li>
                                         <li class="list-group-item">
                                         <b>Billing Status :</b> <a class="float-right text-dark">' . $row['billing_status'] . '</a> 
                                    </li>
                                       </li>
                                         <li class="list-group-item">
                                         <b>Collections :</b> <a class="float-right text-dark">' . $row['collection'] . '</a> 
                                    </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="card-footer clearfix text-center">
                          
                                                 <a class="btn btn-info btn-sm rounded-pill" href="	edit-job.php?id=' . $row['job_id'] . '">
                                                    <i class="fa fa-pencil fs-18"></i>
                                                </a>
                                                <a class="btn btn-danger btn-sm rounded-pill delete-record" href="#"
                                                    data-id="' . $row['job_id'] . '">
                                                    <i class="fa fa-trash fs-18"></i>
                                                </a>
                        </div>
            ';

// Return the HTML response
echo $html;
