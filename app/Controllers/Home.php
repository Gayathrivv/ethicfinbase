<?php

namespace App\Controllers;

use App\Models\Default_model;


class Home extends BaseController
{
    protected $model;
    protected $db;
    protected $apiCall;
    protected $apiBase;
    public function __construct()
    {
        $this->model = new Default_model();
        $this->db = \Config\Database::connect();
        // $this->session = \Config\Services::session();
        $this->apiCall = \Config\Services::curlrequest();
        $config = new \Config\Api();
        $this->apiBase = $config->apiBaseURL;
    }
    //     public function investorform()
    //     {
    //         // Get the last reference number manually (without modifying your model)
    //         $lastRef = $this->model->getMaxFieldValue('tbl_ethicb_profile', 'reference_no', '');
    //         // dd($lastRef);
    //         // exit();
    //         if ($lastRef) {
    //             $lastNum = (int)substr($lastRef, 4); // Extract number from 'CLNT001'
    //             $nextRef = 'INVR' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
    //         } else {
    //             $nextRef = 'INVR001';
    //         }

    //         // Use your custom model method for dropdown data
    //         $businessTypes = $this->model->get_specific_columns(
    //             'tbl_business_type',
    //             ['id', 'business_name'],
    //             ['status' => 1]
    //         );

    //         $industries = $this->model->get_specific_columns(
    //             'tbl_industry_type',
    //             ['id', 'industry_type']
    //         );
    //         $countries = $this->model->get_spectestific_columns(
    //             'tbl_countries',
    //             ['id', 'name', 'currency'],
    //             ['status' => 0] // Optional: if your table has a status column
    //         );


    //         return view('investment/investment/createinvestor', [
    //             'industries'    => $industries,
    //             'businessTypes' => $businessTypes,
    //             'reference_no'  => $nextRef,
    //             'countries'     => $countries
    //         ]);
    //     }

    public function index() {}

    public function test()
    {
        try {
            // Call second application API
            $response = $this->apiCall->post($this->apiBase . 'api/test', [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);

            if (!empty($result['status']) && $result['status'] === 'success') {
                // If API returned success
                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => $result['message'] ?? 'Successful',
                ]);
            } else {
                // If API returned failure
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => $result['message'] ?? 'Add investor failed',
                ]);
            }
        } catch (\Exception $e) {
            // Return error as JSON
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'API call failed: ' . $e->getMessage(),
            ]);
        }
    }
    public function testget()
    {
        try {
            // Call second application API

            $response = $this->apiCall->get($this->apiBase . 'api/gettest', []);

            $result = json_decode($response->getBody(), true);
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => $result
            ]);
            if (!empty($result['status']) && $result['status'] === 'success') {
                // If API returned success
                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => $result['message'] ?? 'Successful',
                ]);
            } else {
                // If API returned failure
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => $result['message'] ?? 'Add investor failed',
                ]);
            }
        } catch (\Exception $e) {
            // Return error as JSON
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'API call failed: ' . $e->getMessage(),
            ]);
        }
    }

    public function testupdate()
    {

        try {
            // Call second application API

            $response = $this->apiCall->post($this->apiBase . 'api/update', [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);

            if (!empty($result['status']) && $result['status'] === true) {
                // If API returned success
                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => $result['message'] ?? 'Successful',
                ]);
            } else {
                // If API returned failure
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => $result['message'] ?? 'Add investor failed',
                ]);
            }
        } catch (\Exception $e) {
            // Return error as JSON
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'API call failed: ' . $e->getMessage(),
            ]);
        }
    }





    public function addInvestor()
    {
        try {
            $response = $this->apiCall->post(base_url('api/submit-investor'), [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'API call failed: ' . $e->getMessage());
        }

        if (!empty($result['status']) && $result['status'] === 'success') {
            return redirect()->to('listinvestor')->with('success', $result['message']);
        } else {
            return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Add investor failed');
        }
    }

    //     public function addInvestor()
    //     {
    //         $request = $this->request;
    //         // Step 1: Generate next reference number in the format CLNT001, CLNT002...
    //         $lastRef = $this->model->getMaxFieldValue('tbl_ethicb_profile', 'reference_no', 'INVR');
    //         if ($lastRef) {
    //             $lastNum = (int)substr($lastRef, 4); // Extract number from 'CLNT001'
    //             $nextNum = str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
    //         } else {
    //             $nextNum = 'INVR001';
    //         }

    //         $referenceNo = 'INVR' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    //         $profileData = [
    //             'name' => $request->getPost('investor_name'),
    //         ];
    //         $profileId = $this->model->insert_to_tb('tbl_profile', $profileData);

    //         $accData = [
    //             'profile_id' => $profileId,
    //             'type' => 1,
    //             'subtype' => 2,
    //             'mop' => 1,
    //             'name' => $request->getPost('investor_name'),
    //         ];
    //         $accId = $this->model->insert_to_tb('tbl_account', $accData);

    //         $transactionData = [
    //             'acc_id' => $accId,
    //             'acc_name' => $request->getPost('investor_name'),
    //         ];
    //         $accId = $this->model->insert_to_tb('tbl_transactions_sub', $transactionData);

    //         // Step 1: Insert Investor Data
    //         $investorData = [
    //             'profile_id' => $profileId,
    //             'reference_no' => $referenceNo, //$request->getPost('reference_number'),
    //             'customer_name' => $request->getPost('investor_name'),
    //             'email' => $request->getPost('email'),
    //             'customer_type' => 0,
    //             'dial_code' => $request->getPost('country_code'),
    //             'office_number' => $request->getPost('phone_number'),
    //             // 'nationality' => $request->getPost('nationality'),

    //             'building_no' => $request->getPost('building_no'),
    //             'street_name' => $request->getPost('street_name'),
    //             'district' => $request->getPost('district'),
    //             'city' => $request->getPost('city'),
    //             'country' => $request->getPost('country'),
    //             'pincode' => $request->getPost('pincode'),

    //             // 'payout_currency' => $request->getPost('payout_currency'),

    //             'priority_level' => $request->getPost('priority'),
    //             'customer_subtype' => $request->getPost('investor_type'),
    //             'assigned_account_manager' => $request->getPost('assigned_account_manager'),

    //             'description' => $request->getPost('description'),

    //             'added_by' => session()->get('user_id') ?? 1,
    //             'ip_address' => $request->getIPAddress(),
    //             'datetime' => date('Y-m-d H:i:s'),
    //             'status' => 0
    //         ];
    //         // Insert investor and get ID
    //         $investorId = $this->model->insert_to_tb('tbl_ethicb_profile', $investorData);

    //         $bankData = [
    //             'profile_id' => $profileId,
    //             'name' => $request->getPost('investor_name'),
    //             'branch_name' => $request->getPost('bank_name'),
    //             'acc_name' => $request->getPost('account_holder_name'),
    //             'acc_no' => $request->getPost('account_number'),
    //             'swift_no' => $request->getPost('ifsc_swift_code'),
    //             'type' => 2,
    //             'status' => 0,
    //         ];
    //         $this->model->insert_to_tb('tbl_bankdetails', $bankData);

    //         $docTypes  = $this->request->getPost('id_proof_type');

    //         $documents = $this->request->getFileMultiple('id_proof_document');
    //         // dd($documents);
    //         // exit();
    //         if (is_array($documents)) {
    //             foreach ($documents as $i => $file) {
    //                 if ($file && $file->isValid() && !$file->hasMoved()) {
    //                     $newName = $file->getRandomName();
    //                     $file->move('uploads/documents/', $newName);

    //                     $docData = [
    //                         'customer_id' => $investorId,
    //                         'proof_type'    => $docTypes[$i] ?? 0,
    //                         'document'    => $newName,
    //                         'added_by'    => session()->get('user_id') ?? 1,
    //                         'ip_address'  => $this->request->getIPAddress(),
    //                         'datetime'    => date('Y-m-d H:i:s'),
    //                         'status'        => 0,

    //                     ];
    //                     $this->model->insert_to_tb('tbl_documents', $docData);
    //                 }
    //             }
    //         }
    //         $websiteTypes = $this->request->getPost('website_type');
    // $websiteUrls  = $this->request->getPost('website_url');

    // if (is_array($websiteUrls)) {
    //     foreach ($websiteUrls as $i => $url) {
    //         if (empty($url)) continue;

    //         $websiteData = [
    //             'customer_id'   => $investorId,
    //             'website_type'  => $websiteTypes[$i] ?? '',
    //             'website_url'   => $url,
    //             'added_by'      => session()->get('user_id') ?? 1,
    //             'ip_address'    => $this->request->getIPAddress(),
    //             'datetime'      => date('Y-m-d H:i:s'),
    //         ];
    //         $this->model->insert_to_tb('tbl_website', $websiteData);
    //     }
    // }

    //         // Step 2: Insert Contacts into tbl_customer_contacts
    //         $names       = $request->getPost('contact_name');
    //         $designs     = $request->getPost('designation');
    //         $emails      = $request->getPost('contact_email');
    //         $mobiles     = $request->getPost('contact_mobile');
    //         $whatsapps   = $request->getPost('contact_whatsapp_no');
    //         $primaryIdx  = $request->getPost('key_status'); // should be the index of the primary contact
    //         foreach ($names as $i => $name) {
    //             if (empty($name)) continue;

    //             $contactData = [
    //                 'customer_id'     => $investorId,
    //                 'name'            => $name,
    //                 'designation'     => $designs[$i] ?? '',
    //                 'email'           => $emails[$i] ?? '',
    //                 'contact_no'      => $mobiles[$i] ?? '',
    //                 'whatsapp_number' => $whatsapps[$i] ?? '',
    //                 'is_primary'      => $primaryIdx[$i] ?? '',
    //                 'status'          => 0,
    //                 'added_by'        => session()->get('user_id') ?? 1,
    //                 'ip_address'      => $request->getIPAddress(),
    //                 'date_time'       => date('Y-m-d H:i:s')
    //             ];

    //             $this->model->insert_to_tb('tbl_customer_contacts', $contactData);
    //         }
    //         return redirect()->to('/listinvestor')->with('success', 'Investor and contacts added successfully.');
    //     }







    //     public function listInvestors()
    //     {
    //         $search = $this->request->getGet('searchCustomer');
    //         $type = $this->request->getGet('investor_type');
    //         $manager = $this->request->getGet('manager');
    //         $country = $this->request->getGet('country');
    //         $currentPage = $this->request->getVar('page-nr') ?? 1;
    //         $rows_per_page = 10;
    //         $start = ($currentPage - 1) * $rows_per_page;

    //         $mainTable = 'tbl_ethicb_profile';
    //         $columns = ['tbl_ethicb_profile.*', 'c.name as country_name'];

    //         $joins = [
    //             'tbl_customer_contacts cc' => 'cc.customer_id = tbl_ethicb_profile.id',
    //             'tbl_countries c' => 'c.id = tbl_ethicb_profile.country',
    //         ];

    //         $conditions = [
    //             'tbl_ethicb_profile.status' => 0,
    //             'tbl_ethicb_profile.customer_type' => 0,
    //         ];
    //         if (!empty($search)) {
    //             $conditions['tbl_ethicb_profile.customer_name LIKE'] = "%$search%";
    //         }

    //         // Filter by investor_type mapped to customer_subtype
    //         if (!empty($type)) {
    //             switch ($type) {
    //                 case '1': // Individual
    //                     $conditions['tbl_ethicb_profile.customer_subtype'] = 0;
    //                     break;
    //                 case '2': // Company
    //                     $conditions['tbl_ethicb_profile.customer_subtype'] = 1;
    //                     break;
    //                 case '3': // Group
    //                     $conditions['tbl_ethicb_profile.customer_subtype'] = 2;
    //                     break;
    //                 default:
    //                     // If any other value, ignore or handle here
    //                     break;
    //             }
    //         }

    //         // Filter by manager
    //         if (!empty($manager)) {
    //             $conditions['tbl_ethicb_profile.assigned_account_manager'] = $manager;
    //         }

    //         // Filter by country
    //         if (!empty($country)) {
    //             $conditions['c.id'] = $country;
    //         }

    //         $orderBy = ['tbl_ethicb_profile.id' => 'DESC'];

    //         // Count query: separate, no joined columns
    //         $countConditions = [
    //             'status' => 0,
    //             'customer_type' => 0
    //         ];

    //         $investorsCount = $this->model->get_specific_columns(
    //             'tbl_ethicb_profile',
    //             ['COUNT(DISTINCT id) AS total_count'],
    //             $countConditions
    //         );

    //         $totalItems = (int) ($investorsCount[0]['total_count'] ?? 0);
    //         $totalPages = ceil($totalItems / $rows_per_page);
    //         $groupBy = ['tbl_ethicb_profile.id'];
    //         $orderBy = ['tbl_ethicb_profile.id' => 'DESC'];
    //         $countries = $this->model->get_specific_columns(
    //             'tbl_countries',
    //             'id, name',
    //             ['status' => 0]
    //         );

    //         $accountmanagers = $this->model->get_specific_columns(
    //             'tbl_ethicb_profile',
    //             'id, assigned_account_manager',
    //             ['status' => 0]
    //         );
    //         $investors = $this->model->getJoinedDataPagination(
    //             $mainTable,
    //             $joins,
    //             $columns,
    //             $conditions,
    //             'array',
    //             $groupBy,
    //             $orderBy,
    //             $rows_per_page,
    //             $start
    //         );
    //         return view('investment/listinvestor', [
    //             'investors' => $investors,
    //             'totalPages' => $totalPages,
    //             'page' => $currentPage,
    //             'itemsPerPage' => $rows_per_page,
    //             'search' => $search,
    //             'accManagers' => $accountmanagers,
    //             'countries' => $countries,
    //             'investor_type' => $type,
    //             'manager_filter' => $manager,
    //             'country_filter' => $country,
    //         ]);
    //     }
    // public function investorview()
    //     {
    //         $id = $this->request->getGet('id');
    //         $joins = [
    //             'tbl_customer_contacts' => 'tbl_customer_contacts.customer_id = tbl_ethicb_profile.id',
    //             'tbl_investment' => 'tbl_investment.investor_id = tbl_ethicb_profile.id',
    //             'tbl_client_projects' => 'tbl_client_projects.id = tbl_investment.project_id',
    //             'tbl_bankdetails bank' => 'bank.profile_id = tbl_ethicb_profile.profile_id',
    //             'tbl_countries' => 'tbl_countries.id = tbl_ethicb_profile.country',
    //         ];

    //         $columns = [
    //             'tbl_ethicb_profile.*',
    //             // Contact details
    //             'tbl_customer_contacts.name',
    //             'tbl_customer_contacts.designation',
    //             'tbl_customer_contacts.email AS contact_email',
    //             'tbl_customer_contacts.contact_no',
    //             'tbl_customer_contacts.whatsapp_number',
    //             'bank.branch_name',
    //             'bank.acc_name',
    //             'bank.acc_no',
    //             'bank.swift_no',
    //             // Project details
    //             'tbl_client_projects.project_name',
    //             // 'tbl_client_projects.project_description',
    //             'tbl_client_projects.start_date',
    //             'tbl_client_projects.roi_type',
    //             'tbl_client_projects.maturity_date',
    //             //counry
    //             'tbl_countries.name as country_name',
    //             // Investment details
    //             'tbl_investment.id as inv_id',
    //             'tbl_investment.investment_date',
    //             'tbl_investment.amount',
    //             'tbl_investment.maturity_date AS investment_maturity_date',
    //             'tbl_ethicb_profile.customer_name',
    //         ];

    //         $conditions = ['tbl_ethicb_profile.id' => $id, 'tbl_ethicb_profile.status' => 0];

    //         $result = $this->model->getJoinedData('tbl_ethicb_profile', $joins, $columns, $conditions);
    //         if (empty($result)) {
    //             return redirect()->to(base_url('listinvestor'))->with('error', 'Investor not found.');
    //         }
    //         $investor = $result[0];
    //         $contacts = [];
    //         $projects = [];
    //         $investments = [];
    //         $seenContacts = [];
    //         $seenProjects = [];
    //         $seenInvestments = [];
    //         $websites = [];
    //         $documents = [];
    //         $seenWebsites = [];
    //         $seenDocuments = [];
    //         foreach ($result as $row) {
    //             $contactKey = $row['name'] . '|' . $row['contact_email'] . '|' . $row['contact_no'];
    //             if (!isset($seenContacts[$contactKey])) {
    //                 $contacts[] = [
    //                     'name' => $row['name'],
    //                     'designation' => $row['designation'],
    //                     'email' => $row['contact_email'],
    //                     'contact_no' => $row['contact_no'],
    //                     'whatsapp_number' => $row['whatsapp_number']
    //                 ];
    //                 $seenContacts[$contactKey] = true;
    //             }

    //             $projectKey = $row['project_name'] . '|' . $row['start_date'];
    //             if (!isset($seenProjects[$projectKey])) {
    //                 $projects[] = [
    //                     'project_name' => $row['project_name'],
    //                     // 'project_description' => $row['project_description'],
    //                     'start_date' => $row['start_date'],
    //                     'roi_type' => $row['roi_type'],
    //                     'maturity_date' => $row['maturity_date']
    //                 ];
    //                 $seenProjects[$projectKey] = true;
    //             }

    //             if (!empty($row['investment_date']) && !empty($row['customer_name'])) {
    //                 $investmentKey = $row['inv_id']; // assuming this is unique
    //                 if (!isset($seenInvestments[$investmentKey])) {
    //                     $investments[] = [
    //                         'inv_id' => $row['inv_id'],
    //                         'investment_date' => $row['investment_date'],
    //                         'customer_name' => $row['customer_name'],
    //                         'project_name' => $row['project_name'],
    //                         'amount' => $row['amount'],
    //                         'maturity_date' => $row['investment_maturity_date']
    //                     ];
    //                     $seenInvestments[$investmentKey] = true;
    //                 }
    //             }

    //         return view('investment/investorview', [
    //             'investor' => $investor,
    //             'contacts' => $contacts,
    //             'projects' => $projects,
    //             'investments' => $investments,
    //             'documents' => $documents,
    //             'websites' => $websites
    //         ]);
    //     }
    //     }

    // public function editinvestor()
    // {
    //     $id = $this->request->getGet('id');
    //     // dd($id);
    //     // exit();
    //     $mainTable = 'tbl_ethicb_profile ep';
    //     $columns = [
    //         'ep.id as cust_id',
    //         'ep.profile_id',
    //         'ep.profile_id',
    //         'ep.customer_name',
    //         'ep.dial_code',
    //         'ep.office_number',
    //         'ep.email',
    //         'ep.building_no',
    //         'ep.street_name',
    //         'ep.city',
    //         'ep.district',
    //         'ep.country',
    //         'ep.pincode',
    //         'ep.customer_type',
    //         'ep.customer_subtype',
    //         'ep.priority_level',
    //         'ep.reference_no',
    //         'ep.assigned_account_manager',
    //         'bank.id as bank_id',
    //         'bank.acc_name',
    //         'bank.branch_name',
    //         'bank.acc_no',
    //         'bank.swift_no',
    //         'cc.name AS person',
    //         'cc.designation',
    //         'cc.email AS personal_mail',
    //         'cc.contact_no',
    //         'cc.whatsapp_number',
    //         'c.id AS country_id',
    //         'c.name AS country_name',
    //         'c.currency',
    //     ]; // Important: must be an array
    //     $joins = [
    //         'tbl_customer_contacts cc' => 'cc.customer_id = ep.id',
    //         'tbl_bankdetails bank' => 'bank.profile_id = ep.profile_id',
    //         'tbl_countries c' => 'c.id = ep.country',
    //         // 'tbl_documents doc' => 'doc.customer_id = ep.id',
    //         // 'tbl_website web' => 'web.customer_id = ep.id',
    //     ];
    //     $conditions = ['ep.status' => 0, 'ep.id' => $id]; // Show only active investors
    //     $orderBy = ['ep.id' => $id]; // Order by latest
    //     // Fetch from tbl_ethicb_profile based on ID
    //     $result = $this->model->getJoinedData(
    //         $mainTable,
    //         $joins,
    //         $columns,
    //         $conditions,
    //         'array',   // Return as array of rows
    //         '',        // No group by
    //         $orderBy
    //     );

    //     $countries = $this->model->get_specific_columns(
    //         'tbl_countries',
    //         ['id', 'name', 'currency'],
    //         ['status' => 0] // Optional: if your table has a status column
    //     );
    //     $proofs = $this->model->get_specific_columns(
    //         'tbl_documents',
    //         ['id', 'doc_type', 'document', 'proof_type', 'customer_id'],
    //         ['status' => 0, 'customer_id' => $id] // Optional: if your table has a status column
    //     );
    //     $contacts = $this->model->get_specific_columns(
    //         'tbl_customer_contacts',
    //         [],
    //         ['customer_id' => $id] // Optional: if your table has a status column
    //     );

    //     $websites = $this->model->get_specific_columns(
    //         'tbl_website',
    //         [],
    //         ['customer_id' => $id] // Optional: if your table has a status column
    //     );
    //     // dd($proofs);
    //     // exit();
    //     if (!empty($result)) {
    //         // You can pass this data to a view instead of echoing JSON if you're loading an edit page
    //         return view('investment/editinvestor', [
    //             'investor' => $result[0],
    //             'countries' => $countries,
    //             'proofs' => $proofs,
    //             'contacts' => $contacts,
    //             'websites' => $websites,
    //         ]);
    //     } else {
    //         // Optionally load a custom 404 view or redirect with error message
    //         return redirect()->to(base_url('listinvestor'))->with('error', 'Investor not found');
    //     }
    // }

    public function investorform()
    {
        // Call API to get investor form data
        $response = $this->apiCall->get(base_url('api/investor_form_data'));

        // Decode API response
        $result = json_decode($response->getBody(), true);

        // Handle possible API errors
        if (!$result || !isset($result['reference_no'])) {
            // Handle error - maybe show defaults
            $result = [
                'industries'    => [],
                'businessTypes' => [],
                'reference_no'  => 'INVR001',
                'countries'     => [],
            ];
        }


        // Pass data to view
        return view('investment/createinvestor', [
            'industries'    => $result['industries'],
            'businessTypes' => $result['businessTypes'],
            'reference_no'  => $result['reference_no'],
            'countries'     => $result['countries']
        ]);
    }
    // public function addInvestor()
    // {
    //     helper(['form']);
    //     $request = $this->request;

    //     try {
    //         // Prepare form data
    //         $formData = $this->request->getPost();

    //         // Handle file uploads for documents
    //         $documents = $this->request->getFileMultiple('id_proof_document');
    //         $uploadedFiles = [];

    //         if (is_array($documents)) {
    //             foreach ($documents as $i => $file) {
    //                 if ($file && $file->isValid() && !$file->hasMoved()) {
    //                     $newName = $file->getRandomName();
    //                     $file->move('uploads/documents/', $newName);
    //                     $uploadedFiles[] = $newName;
    //                 }
    //             }
    //         }

    //         // Add uploaded file names to form data
    //         $formData['uploaded_documents'] = $uploadedFiles;

    //         // Make API call
    //         $response = $this->apiCall->post(base_url('api/submit-investor'), [
    //             'form_params' => $formData
    //         ]);

    //         $result = json_decode($response->getBody(), true);

    //         // Return JSON response for AJAX calls
    //         if ($this->request->isAJAX()) {
    //             if (!empty($result['status']) && $result['status'] === 'success') {
    //                 return $this->respond([
    //                     'status' => 'success',
    //                     'message' => $result['message'] ?? 'Investor added successfully.',
    //                 ]);
    //             } else {
    //                 return $this->respond([
    //                     'status' => 'error',
    //                     'message' => $result['message'] ?? 'Failed to add investor',
    //                 ], 400);
    //             }
    //         }

    //         // Handle regular form submission
    //         if (!empty($result['status']) && $result['status'] === 'success') {
    //             return redirect()->to('listinvestor')->with('success', $result['message'] ?? 'Investor added successfully.');
    //         } else {
    //             return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Failed to add investor');
    //         }

    //     } catch (\Exception $e) {
    //         // Handle AJAX error response
    //         if ($this->request->isAJAX()) {
    //             return $this->respond([
    //                 'status' => 'error',
    //                 'message' => 'API call failed: ' . $e->getMessage(),
    //             ], 500);
    //         }

    //         // Handle regular form submission error
    //         return redirect()->back()->withInput()->with('error', 'API call failed: ' . $e->getMessage());
    //     }
    // }

    public function listInvestors()
    {
        $search = $this->request->getGet('searchCustomer');
        $type = $this->request->getGet('investor_type');
        $manager = $this->request->getGet('manager');
        $country = $this->request->getGet('country');

        $response = $this->apiCall->get(base_url('api/getInvestorsList'), [
            'query' => [
                'searchCustomer' => $search,
                'investor_type' => $type,
                'manager' => $manager,
                'country' => $country,
                'page-nr' => $this->request->getGet('page-nr') ?? 1,
            ]
        ]);

        $result = json_decode($response->getBody(), true);

        $investors = $result['investors'];
        $totalPages = $result['totalPages'];
        $currentPage = $result['currentPage'];
        $rowsPerPage = $result['rowsPerPage'];
        $countries = $result['countries'];
        $accManagers = $result['accManagers'];
        $investorType = $result['investor_type'];
        $managerFilter = $result['manager_filter'];
        $countryFilter = $result['country_filter'];
        $search = $result['search'];

        return view('investment/listinvestor', [
            'investors' => $investors,
            'totalPages' => $totalPages,
            'page' => $currentPage,
            'itemsPerPage' => $rowsPerPage,
            'search' => $search,
            'accManagers' => $accManagers,
            'countries' => $countries,
            'investor_type' => $investorType,
            'manager_filter' => $managerFilter,
            'country_filter' => $countryFilter,
        ]);
    }
    public function investorview()
    {
        $id = $this->request->getGet('id');

        // API call
        $response = $this->apiCall->get(base_url('api/getInvestorView'), [
            'query' => [
                'id' => $id
            ]
        ]);

        $result = json_decode($response->getBody(), true);

        if (empty($result['investor'])) {
            return redirect()->to('listinvestor')->with('error', 'Investor not found.');
        }

        return view('investment/investorview', [
            'investor' => $result['investor'],
            'contacts' => $result['contacts'],
            'projects' => $result['projects'],
            'investments' => $result['investments'],
            'documents' =>  $result['documents'],  // Optional if you want to load documents separately
            'websites' =>  $result['websites'],    // Same here
        ]);
    }

    public function editinvestor()
    {
        $id = $this->request->getGet('id');

        // Call internal API to fetch investor edit data
        try {
            $response = $this->apiCall->get(base_url('api/getEditInvestor'), [
                'query' => [
                    'id' => $id
                ]
            ]);

            $result = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return redirect()->to('listinvestor')->with('error', 'API request failed: ' . $e->getMessage());
        }

        if (empty($result['investor'])) {
            return redirect()->to('listinvestor')->with('error', 'Investor not found.');
        }

        return view('investment/editinvestor', [
            'investor' => $result['investor'],
            'countries' => $result['countries'] ?? [],
            'proofs' => $result['proofs'] ?? [],
            'contacts' => $result['contacts'] ?? [],
            'websites' => $result['websites'] ?? [],
        ]);
    }
    public function delete_investor()
    {
        $id = $this->request->getPost('id');  // ✅ Using GET query param, like your example

        if (empty($id)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Invalid request. ID is missing.'
            ]);
        }

        // API call to delete investor (using GET with query param)
        $response = $this->apiCall->get(base_url('api/delete_investor'), [
            'query' => [
                'id' => $id
            ]
        ]);

        $result = json_decode($response->getBody(), true);

        return $this->response->setJSON($result);
    }

    // public function updateInvestor()
    // {
    //     $id = $this->request->getPost('customer_id');
    //     $profile_id = $this->request->getPost('profile_id');

    //     $request = $this->request;
    //     $profileData = [
    //         'name' => $request->getPost('customer_name'),
    //     ];
    //     $condition = ['id' => $profile_id];
    //     $profileId = $this->model->update_Record('tbl_profile', $profileData, $condition);
    //     $accData = [
    //         // 'profile_id' => $profileId,
    //         'type' => 1,
    //         'subtype' => 2,
    //         'mop' => 1,
    //     ];
    //     $accId = $this->model->update_Record('tbl_account', $accData, ['profile_id' => $profileId]);

    //     $transactionData = [
    //         // 'acc_id' => $accId,
    //         'acc_name' => $request->getPost('customer_name'),
    //     ];
    //     $accId = $this->model->update_Record('tbl_transactions_sub', $transactionData, ['acc_id' => $accId]);

    //     // Step 1: Insert Investor Data
    //     $investorData = [
    //         // 'profile_id' => $profileId,
    //         'reference_no' => $request->getPost('reference_number'),
    //         'customer_name' => $request->getPost('customer_name'),
    //         'email' => $request->getPost('email'),
    //         'customer_type' => 0,
    //         'dial_code' => $request->getPost('country_code'),
    //         'office_number' => $request->getPost('phone_number'),
    //         // 'nationality' => $request->getPost('nationality'),

    //         'building_no' => $request->getPost('building_no'),
    //         'street_name' => $request->getPost('street_name'),
    //         'district' => $request->getPost('district'),
    //         'city' => $request->getPost('city'),
    //         'country' => $request->getPost('country'),
    //         'pincode' => $request->getPost('pincode'),

    //         // 'payout_currency' => $request->getPost('payout_currency'),

    //         'priority_level' => $request->getPost('priority'),
    //         'customer_subtype' => $request->getPost('investor_type'),
    //         'assigned_account_manager' => $request->getPost('assigned_account_manager'),

    //         'description' => $request->getPost('description'),
    //         'added_by' => session()->get('user_id') ?? 1,
    //         'ip_address' => $request->getIPAddress(),
    //         'datetime' => date('Y-m-d H:i:s'),
    //         'status' => 0
    //     ];
    //     // Insert investor and get ID
    //     $investorId = $this->model->update_Record('tbl_ethicb_profile', $investorData, ['id' => $id]);

    //     $bankData = [
    //         // 'profile_id' => $profileId,
    //         'name' => $request->getPost('customer_name'),
    //         'branch_name' => $request->getPost('bank_name'),
    //         'acc_name' => $request->getPost('account_holder_name'),
    //         'acc_no' => $request->getPost('account_number'),
    //         'swift_no' => $request->getPost('ifsc_swift_code'),
    //         'type' => 2,
    //         'status' => 0,
    //     ];
    //     $this->model->update_Record('tbl_bankdetails', $bankData, ['profile_id' => $profileId]);
    //     //$contact_id = $this->model->get_specific_columns('tbl_customer_contacts', 'id', ['customer_id' => $id, 'is_primary' => 1]);
    //     // Step 2: Insert Contacts into tbl_customer_contacts
    //     $names       = $request->getPost('contact_name');
    //     $designs     = $request->getPost('designation');
    //     $emails      = $request->getPost('contact_email');
    //     $mobiles     = $request->getPost('contact_mobile');
    //     $whatsapps   = $request->getPost('contact_whatsapp_no');
    //     $primaryIdx  = $request->getPost('key_status');  // index of primary contact
    //     $contact_ids = $request->getPost('contact_id');  // array of contact IDs

    //     foreach ($names as $i => $name) {
    //         if (empty($name)) continue;

    //         $contactId = $contact_ids[$i] ?? null;
    //         if (empty($contactId)) continue; // Skip if ID is missing

    //         $contactData = [
    //             'customer_id'     => $investorId,
    //             'name'            => $name,
    //             'designation'     => $designs[$i] ?? '',
    //             'email'           => $emails[$i] ?? '',
    //             'contact_no'      => $mobiles[$i] ?? '',
    //             'whatsapp_number' => $whatsapps[$i] ?? '',
    //             'is_primary'      => $primaryIdx[$i] ?? '',
    //             'status'          => 0,
    //             'ip_address'      => $request->getIPAddress(),
    //             'date_time'       => date('Y-m-d H:i:s')
    //         ];

    //         $condition1 = ['id' => $contactId];
    //         $this->model->update_Record('tbl_customer_contacts', $contactData, $condition1);
    //     }

    //     return redirect()->to('/listinvestor')->with('success', 'Investor and contacts Updated successfully.');
    // }

    // public function updateInvestor()
    // {
    //     try {
    //         $response = $this->apiCall->post(base_url('api/update-investor'), [
    //             'form_params' => $this->request->getPost()
    //         ]);

    //         $result = json_decode($response->getBody(), true);
    //     } catch (\Exception $e) {
    //         return redirect()->back()->with('error', 'API call failed: ' . $e->getMessage());
    //     }

    //     if (!empty($result['status'])) {
    //         return redirect()->to('listinvestor')->with('success', $result['message']);
    //     } else {
    //         return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Update failed');
    //     }
    // }
    public function updateInvestor()
    {
        try {
            $response = $this->apiCall->post(base_url('api/update-investor'), [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'API call failed: ' . $e->getMessage());
        }

        if (!empty($result['status'])) {
            return redirect()->to('listinvestor')->with('success', $result['message']);
        } else {
            return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Update failed');
        }
    }



    // hajara
    // public function investeeform()
    //     {
    //         // Use generalized model to fetch last reference number starting with 'CLNT'
    //         $lastRef = $this->model->getMaxFieldValue('tbl_ethicb_profile', 'reference_no', 'CLNT');

    //         if ($lastRef) {
    //             $lastNum = (int)substr($lastRef, 4); // Extract number from 'CLNT001'
    //             $nextRef = 'CLNT' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
    //         } else {
    //             $nextRef = 'CLNT001';
    //         }

    //         // Fetch dropdown options
    //         $businessTypes = $this->model->get_specific_columns(
    //             'tbl_business_type',
    //             ['id', 'business_name'],
    //             ['status' => 0]
    //         );

    //         $industries = $this->model->get_specific_columns(
    //             'tbl_industry_type',
    //             ['id', 'industry_type']
    //         );

    //         $countries = $this->model->get_specific_columns(
    //             'tbl_countries',
    //             ['id', 'name']
    //         );

    //         // Load the view
    //         return view('investment/createinvestee', [
    //             'reference_no'   => $nextRef,
    //             'businessTypes'  => $businessTypes,
    //             'industries'     => $industries,
    //             'countries'      => $countries
    //         ]);
    //     }




    public function investeeformsubmit()
    {
        try {
            $apiUrl = base_url('api/investeeformsubmit');
            log_message('debug', 'API URL: ' . $apiUrl); // Debug the URL

            $response = $this->apiCall->post($apiUrl, [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            log_message('error', 'API call failed: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Connection error: Unable to submit investee form. Please check your internet connection and try again.');
        }

        // Fixed: Check for 'success' key instead of 'status'
        if (!empty($result['success']) && $result['success'] === true) {
            return redirect()->to('investeelist')->with('success', $result['message']);
        } else {
            $errorMessage = $result['message'] ?? 'Submission failed: Please verify all required fields are filled correctly and try again.';
            return redirect()->back()->withInput()->with('error', $errorMessage);
        }
    }


    // public function investeeformsubmit()
    // {
    //     // Prepare the payload for the API call
    //     $formParams = $this->request->getPost();
    //     $multipart = [];

    //     // Handle file uploads for documents
    //     $documents = $this->request->getFileMultiple('document');
    //     $docTypes  = $this->request->getPost('doc_type');

    //     if ($documents && is_array($documents)) {
    //         foreach ($documents as $i => $file) {
    //             if ($file->isValid() && !$file->hasMoved()) {
    //                 $multipart[] = [
    //                     'name'     => 'document[' . $i . ']',
    //                     'contents' => fopen($file->getTempName(), 'r'),
    //                     'filename' => $file->getClientName()
    //                 ];

    //                 $multipart[] = [
    //                     'name'     => 'doc_type[' . $i . ']',
    //                     'contents' => $docTypes[$i] ?? 3
    //                 ];
    //             }
    //         }
    //     }

    //     // Append all other POST fields to the multipart payload (exclude doc_type as it's handled above)
    //     foreach ($formParams as $key => $value) {
    //         // Skip doc_type as it's already handled with file uploads
    //         if ($key === 'doc_type') {
    //             continue;
    //         }

    //         if (is_array($value)) {
    //             // Handle array fields
    //             foreach ($value as $i => $v) {
    //                 // Ensure the value is a string
    //                 $stringValue = is_array($v) ? json_encode($v) : (string)$v;
    //                 $multipart[] = [
    //                     'name'     => "{$key}[{$i}]",
    //                     'contents' => $stringValue
    //                 ];
    //             }
    //         } else {
    //             // Handle non-array fields
    //             $multipart[] = [
    //                 'name'     => $key,
    //                 'contents' => (string)$value
    //             ];
    //         }
    //     }

    //     // Call the API
    //     $response = $this->apiCall->post(base_url('api/investeeformsubmit'), [
    //         'multipart' => $multipart
    //     ]);

    //     $result = json_decode($response->getBody(), true);

    //     // Handle successful response
    //     if (!empty($result['success']) && $result['success'] === true) {
    //         $message = $result['message'] ?? 'Investee added successfully.';
    //         $referenceNo = $result['reference_no'] ?? '';

    //         // Add reference number to success message if available
    //         if ($referenceNo) {
    //             $message .= " Reference No: " . $referenceNo;
    //         }

    //         return redirect()->to('listinvestee')->with('success', $message);
    //     } else {
    //         // Handle API error response
    //         $errorMessage = $result['message'] ?? 'Add investee failed';
    //         return redirect()->back()->withInput()->with('error', $errorMessage);
    //     }
    // }


    // public function investeeformsubmit()
    // {
    //     // Prepare the payload for the API call
    //     $formParams = $this->request->getPost();
    //     $multipart = [];

    //     // Handle file uploads for documents
    //     $documents = $this->request->getFileMultiple('document');
    //     $docTypes  = $this->request->getPost('doc_type');

    //     if ($documents && is_array($documents)) {
    //         foreach ($documents as $i => $file) {
    //             if ($file->isValid() && !$file->hasMoved()) {
    //                 $multipart[] = [
    //                     'name'     => 'document[' . $i . ']',
    //                     'contents' => fopen($file->getTempName(), 'r'),
    //                     'filename' => $file->getClientName()
    //                 ];

    //                 $multipart[] = [
    //                     'name'     => 'doc_type[' . $i . ']',
    //                     'contents' => $docTypes[$i] ?? 3
    //                 ];
    //             }
    //         }
    //     }

    //     // Helper function to safely convert any value to string
    //     $safeStringConvert = function($val) {
    //         if (is_array($val)) {
    //             return json_encode($val);
    //         } elseif (is_object($val)) {
    //             return json_encode($val);
    //         } elseif (is_bool($val)) {
    //             return $val ? '1' : '0';
    //         } elseif (is_null($val)) {
    //             return '';
    //         } else {
    //             return (string)$val;
    //         }
    //     };

    //     // Append all other POST fields to the multipart payload (exclude doc_type as it's handled above)
    //     foreach ($formParams as $key => $value) {
    //         // Skip doc_type as it's already handled with file uploads
    //         if ($key === 'doc_type') {
    //             continue;
    //         }

    //         if (is_array($value)) {
    //             // Handle array fields
    //             foreach ($value as $i => $v) {
    //                 $multipart[] = [
    //                     'name'     => "{$key}[{$i}]",
    //                     'contents' => $safeStringConvert($v)
    //                 ];
    //             }
    //         } else {
    //             // Handle non-array fields
    //             $multipart[] = [
    //                 'name'     => $key,
    //                 'contents' => $safeStringConvert($value)
    //             ];
    //         }
    //     }

    //     // Call the API
    //     $response = $this->apiCall->post(base_url('api/investeeformsubmit'), [
    //         'multipart' => $multipart
    //     ]);

    //     $result = json_decode($response->getBody(), true);

    //     // Handle successful response
    //     if (!empty($result['success']) && $result['success'] === true) {
    //         $message = $result['message'] ?? 'Investee added successfully.';
    //         $referenceNo = $result['reference_no'] ?? '';

    //         // Add reference number to success message if available
    //         if ($referenceNo) {
    //             $message .= " Reference No: " . $referenceNo;
    //         }

    //         return redirect()->to('listinvestee')->with('success', $message);
    //     } else {
    //         // Handle API error response
    //         $errorMessage = $result['message'] ?? 'Add investee failed';
    //         return redirect()->back()->withInput()->with('error', $errorMessage);
    //     }
    // }

    // public function investeeformsubmit()
    // {
    //     // Validate if it's a POST request
    //     if (!$this->request->is('post')) {
    //         return redirect()->back()->with('error', 'Invalid request method');
    //     }

    //     try {
    //         // Call the API controller method directly
    //         $apiResponse = $this->apiController->investeeformsubmit();

    //         // Get the response data
    //         $responseBody = $apiResponse->getBody();
    //         $responseData = json_decode($responseBody, true);

    //         // Check if the response is successful
    //         if (isset($responseData['success']) && $responseData['success'] === true) {
    //             // Success - set flash message and redirect
    //             $message = $responseData['message'] ?? 'Investee added successfully.';
    //             $referenceNo = $responseData['reference_no'] ?? '';

    //             session()->setFlashdata('success', $message);
    //             if ($referenceNo) {
    //                 session()->setFlashdata('reference_no', $referenceNo);
    //             }

    //             return redirect()->to('investeelist');
    //         } else {
    //             // API returned error
    //             $errorMessage = $responseData['message'] ?? 'An error occurred while processing the form.';
    //             return redirect()->back()->withInput()->with('error', $errorMessage);
    //         }

    //     } catch (\Exception $e) {
    //         // Log the error for debugging
    //         log_message('error', 'Investee form submission error: ' . $e->getMessage());

    //         // Show user-friendly error
    //         return redirect()->back()->withInput()->with('error', 'Something went wrong. Please try again.');
    //     }
    // }


    //     public function investeeformsubmit()
    //     {
    //          $request = $this->request;

    //         // Step 1: Generate next reference number in the format CLNT001, CLNT002...
    //         $lastRef = $this->model->getMaxFieldValue('tbl_ethicb_profile', 'reference_no', 'CLNT');
    //         if ($lastRef) {
    //             $lastNum = (int)substr($lastRef, 4); // Get number part after "CLNT"
    //             $nextNum = $lastNum + 1;
    //         } else {
    //             $nextNum = 1;
    //         }
    //         $referenceNo = 'CLNT' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    //         // Step 2: Insert into tbl_profile
    //         $profileData = [
    //             'name' => $this->request->getPost('company_name'),
    //         ];
    //         $profileId = $this->model->insert_to_tb('tbl_profile', $profileData);

    //                 $accData = [
    //              'name' => $this->request->getPost('company_name'),
    //             'profile_id' => $profileId,
    //             'type' => 1,
    //             'subtype' => 2,
    //             'mop' => 1,
    //         ];
    //         $accId = $this->model->insert_to_tb('tbl_account', $accData);
    //           $transactionData = [
    //             'acc_id' => $accId,
    //             'acc_name' => $request->getPost('company_name'),
    //         ];
    //         $accId = $this->model->insert_to_tb('tbl_transactions_sub', $transactionData);

    //         // Step 3: Insert into tbl_ethicb_profile
    //         $investeeData = [
    //             'profile_id'=> $profileId,
    //             'customer_name'      => $this->request->getPost('company_name'),
    //             'customer_type'      => 1,
    //             'reference_no'   => $referenceNo,
    //             'registration_no'    => $this->request->getPost('registration_number') ,
    //             // 'dial_code'          =>$this->request->getpost('countryCode'),
    //             'office_number'      => $this->request->getPost('officeNumber'),
    //             'email'              => $this->request->getPost('email'),
    //             'building_no'        => $this->request->getPost('building_no'),
    //             'street_name'        => $this->request->getPost('street_name'),
    //             'district'           => $this->request->getPost('district'),
    //             'city'               => $this->request->getPost('city'),
    //             'country'            => $this->request->getPost('country'),
    //             'pincode'            => $this->request->getPost('pincode'),
    //             'customer_subtype'   => $this->request->getPost('investee_type'),
    //             'industry_id'        => $this->request->getPost('industryType'),
    //             'business_id'        => $this->request->getPost('businessType'),
    //             'description'        => $this->request->getPost('description'),
    //             'status'             => 0,
    //             'added_by'           => session()->get('user_id') ?? 1,
    //             'ip_address'         => $this->request->getIPAddress(),
    //             'datetime'           => date('Y-m-d H:i:s'),
    //         ];
    //         $investeeId = $this->model->insert_to_tb('tbl_ethicb_profile', $investeeData);
    //         // Step 4: Insert contacts
    //         $names      = $this->request->getPost('contact_name');
    //         $designs    = $this->request->getPost('designation');
    //         $emails     = $this->request->getPost('contact_email');
    //         $phones     = $this->request->getPost('contact_mobile');
    //         $whatsapp     = $this->request->getPost('contact_whatsapp_no');
    //         $primaryIdx = $this->request->getPost('primary_contact');
    //         foreach ($names as $i => $name) {
    //             if (empty($name)) continue;
    //             $contactData = [
    //                 'customer_id' => $investeeId,
    //                 'name'        => $name,
    //                 'designation' => $designs[$i] ?? '',
    //                 'email'       => $emails[$i] ?? '',
    //                 'contact_no'  => $phones[$i] ?? '',
    //                 'whatsapp_number'    => $whatsapp[$i] ?? '',
    //                 'is_primary'  => ((string)$i === (string)$primaryIdx) ? 1 : 0,
    //                 'status'      => 1,
    //                 'added_by'    => session()->get('user_id') ?? 1,
    //                 'ip_address'  => $this->request->getIPAddress(),
    //                 'date_time'   => date('Y-m-d H:i:s'),
    //             ];
    //             $this->model->insert_to_tb('tbl_customer_contacts', $contactData);
    //         }
    //         // Step 5: Insert bank details
    //         $bankData = [
    //             'profile_id'    => $profileId,
    //             'name'          => $this->request->getPost('company_name'),
    //             'branch_name'   => $this->request->getPost('bank_name'),
    //             'acc_name'      => $this->request->getPost('account_holder_name'),
    //             'acc_no'        => $this->request->getPost('account_number'),
    //             'swift_no'      => $this->request->getPost('ifsc_swift_code'),
    //             'type'          => 2,
    //             'status'        => 0,
    //         ];
    //         $this->model->insert_to_tb('tbl_bankdetails', $bankData);
    //         // Step 6: Insert websites
    //         $websiteTypes = $this->request->getPost('website_type');
    //         $websiteUrls  = $this->request->getPost('website_url');
    //         foreach ($websiteUrls as $i => $url) {
    //             if (empty($url)) continue;
    //             $websiteData = [
    //                 'customer_id'   => $investeeId,
    //                 'website_type'  => $websiteTypes[$i] ?? '',
    //                 'website_url'   => $url,
    //                 'added_by'      => session()->get('user_id') ?? 1,
    //                 'ip_address'    => $this->request->getIPAddress(),
    //                 'datetime'      => date('Y-m-d H:i:s'),
    //             ];
    //             $this->model->insert_to_tb('tbl_website', $websiteData);
    //         }

    //         // Step 7: Upload documents
    //         $docTypes  = $this->request->getPost('doc_type') ?? [];
    //         $documents = $this->request->getFileMultiple('document');
    //         if (is_array($documents)) {
    //             foreach ($documents as $i => $file) {
    //                 if ($file && $file->isValid() && !$file->hasMoved()) {
    //                     $newName = $file->getRandomName();
    //                     $file->move(WRITEPATH . 'uploads/documents/', $newName);

    //                     $docData = [
    //                         'customer_id' => $investeeId,
    //                         'doc_type'    => $docTypes[$i] ?? 3,
    //                         'document'    => $newName,
    //                         'added_by'    => session()->get('user_id') ?? 1,
    //                         'ip_address'  => $this->request->getIPAddress(),
    //                         'datetime'    => date('Y-m-d H:i:s'),
    //                         'status'        => 0,

    //                     ];
    //                     $this->model->insert_to_tb('tbl_documents', $docData);
    //                 }
    //             }
    //         }
    //         return redirect()->to('investeelist')->with('success', 'Investee added successfully.');
    //     }
    public function investeeform()
    {
        // API call to fetch form data
        $response = $this->apiCall->get(base_url('api/getInvesteeFormData'));
        $result = json_decode($response->getBody(), true);

        return view('investment/createinvestee', [
            'reference_no'   => $result['reference_no'],
            'businessTypes'  => $result['businessTypes'],
            'industries'     => $result['industries'],
            'countries'      => $result['countries']
        ]);
    }

    // public function investeelist()
    // {
    //     // Get filter inputs
    //     $industryFilter = $this->request->getVar('industry_type');
    //     $businessFilter = $this->request->getVar('business_type');
    //     $search = $this->request->getVar('search') ?? '';

    //     // Get dropdown data
    //     $industries = $this->model->get_specific_columns(
    //         'tbl_industry_type',
    //         ['id', 'industry_type']
    //     );

    //     $businessTypes = $this->model->get_specific_columns(
    //         'tbl_business_type',
    //         ['id', 'business_name'],
    //         ['status' => 0]
    //     );

    //     // Pagination
    //     $currentPage = $this->request->getVar('page-nr') ?? 1;
    //     $rows_per_page = 10;
    //     $start = ($currentPage - 1) * $rows_per_page;

    //     // Table and joins
    //     $mainTable = 'tbl_ethicb_profile';
    //     $joins = [
    //         'tbl_industry_type'=> 'tbl_industry_type.id = tbl_ethicb_profile.industry_id',
    //         'tbl_business_type' => 'tbl_business_type.id = tbl_ethicb_profile.business_id'
    //     ];

    //     // Base conditions
    //     $conditions = [
    //         'tbl_ethicb_profile.status' => 0,
    //         'tbl_ethicb_profile.customer_type' => 1
    //     ];

    //     // Apply filters if selected
    //     if (!empty($industryFilter)) {
    //         $conditions['tbl_ethicb_profile.industry_id'] = $industryFilter;
    //     }

    //     if (!empty($businessFilter)) {
    //         $conditions['tbl_ethicb_profile.business_id'] = $businessFilter;
    //     }

    //     // Get all investees with filters applied
    //     $allInvestees = $this->model->getJoinedData(
    //         $mainTable,
    //         $joins,
    //         'tbl_ethicb_profile.*, tbl_industry_type.industry_type, tbl_business_type.business_name',
    //         $conditions,
    //         'array',                  // return type
    //             '',                       // groupBy
    //             ['tbl_ethicb_profile.datetime' => 'DESC'],
    //     );

    //     // Apply search if provided
    //     if (!empty($search)) {
    //         $allInvestees = array_filter($allInvestees, function($item) use ($search) {
    //             return (
    //                 stripos($item['customer_name'], $search) !== false ||
    //                 stripos($item['registration_no'], $search) !== false ||
    //                 stripos($item['email'], $search) !== false
    //             );
    //         });
    //         // Reset array keys
    //         $allInvestees = array_values($allInvestees);
    //     }

    //     // Count for pagination
    //     $totalItems = count($allInvestees);
    //     $totalPages = ceil($totalItems / $rows_per_page);

    //     // Simple pagination
    //     $investees = array_slice($allInvestees, $start, $rows_per_page);

    //     return view('investment/listinvestee', [
    //         'investees' => $investees,
    //         'totalPages' => $totalPages,
    //         'page' => $currentPage,
    //         'itemsPerPage' => $rows_per_page,
    //         'search' => $search,
    //         'industries' => $industries,
    //         'businessTypes' => $businessTypes,
    //         'selectedIndustry' => $industryFilter,
    //         'selectedBusiness' => $businessFilter
    //     ]);
    // }
    public function investeelist()
    {
        $search = $this->request->getGet('search');
        $industryFilter = $this->request->getGet('industry_type');
        $businessFilter = $this->request->getGet('business_type');
        $pageNr = $this->request->getGet('page-nr') ?? 1;

        // API Call
        $response = $this->apiCall->get(base_url('api/getInvesteeList'), [
            'query' => [
                'search' => $search,
                'industry_type' => $industryFilter,
                'business_type' => $businessFilter,
                'page-nr' => $pageNr
            ]
        ]);

        $result = json_decode($response->getBody(), true);

        // Get dropdown data for filters
        $industries = $this->model->get_specific_columns(
            'tbl_industry_type',
            ['id', 'industry_type']
        );

        $businessTypes = $this->model->get_specific_columns(
            'tbl_business_type',
            ['id', 'business_name'],
            ['status' => 0]
        );

        return view('investment/listinvestee', [
            'investees' => $result['leadData'],
            'totalPages' => $result['totalPages'],
            'page' => $result['currentPage'],
            'itemsPerPage' => $result['rowsPerPage'],
            'search' => $result['search'],
            'industries' => $industries,
            'businessTypes' => $businessTypes,
            'selectedIndustry' => $industryFilter,
            'selectedBusiness' => $businessFilter
        ]);
    }
    public function delete_investee($id = null)
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request method.'
            ]);
        }

        if (empty($id)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Missing investee ID.'
            ]);
        }

        $conditions = ['id' => $id];
        $data = ['status' => 1];

        // Get the investee's profile ID
        $investee = $this->model->get_specific_columns('tbl_ethicb_profile', 'profile_id', $conditions);
        if (empty($investee)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Investee not found.'
            ]);
        }

        $profile_id = $investee[0]['profile_id'];

        // Get the account ID linked to the profile
        $account = $this->model->get_specific_columns('tbl_account', 'id', ['profile_id' => $profile_id]);
        if (empty($account)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Investee account not found.'
            ]);
        }

        $account_id = $account[0]['id'];

        // Check for pending debit transactions
        $isTransacted = $this->model->get_specific_columns('tbl_transactions_sub', 'id', ['acc_id' => $account_id, 'status' => 0]);
        if (!empty($isTransacted)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Cannot delete the profile due to pending debit transactions.'
            ]);
        }

        // Perform soft delete (status update)
        $result = $this->model->updateRecord('tbl_ethicb_profile', $data, $conditions);

        if ($result) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Investee deleted successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete the investee.'
            ]);
        }
    }

    // public function investeeview()
    // {
    //     $id = $this->request->getGet('id');

    //     if (!$id || !is_numeric($id)) {
    //         return redirect()->to(base_url('investee'))->with('error', 'Invalid or missing investee ID.');
    //     }

    //     // Table joins
    //     $joins = [
    //         'tbl_business_type' => 'tbl_business_type.id = tbl_ethicb_profile.business_id',
    //         'tbl_industry_type' => 'tbl_industry_type.id = tbl_ethicb_profile.industry_id',
    //         'tbl_customer_contacts' => 'tbl_customer_contacts.customer_id = tbl_ethicb_profile.id',
    //         'tbl_client_projects' => 'tbl_client_projects.customer_id = tbl_ethicb_profile.id',
    //         'tbl_investment' => 'tbl_investment.project_id = tbl_client_projects.id',
    //         'tbl_ethicb_profile AS investor' => 'investor.id = tbl_investment.investor_id',
    //         'tbl_countries c' => 'tbl_ethicb_profile.country = c.id',
    //         'tbl_website' => 'tbl_website.customer_id = tbl_ethicb_profile.id',
    //          'tbl_website' => 'tbl_website.customer_id = tbl_ethicb_profile.id'

    //     ];

    //     // Columns to retrieve
    //     $columns = [
    //         'tbl_ethicb_profile.*',
    //         'tbl_business_type.business_name',
    //         'tbl_industry_type.industry_type',

    //         // Contact details
    //         'tbl_customer_contacts.name',
    //         'tbl_customer_contacts.designation',
    //         'tbl_customer_contacts.email AS contact_email',
    //         'tbl_customer_contacts.contact_no',

    //         // Project details
    //         'tbl_client_projects.project_name',
    //         'tbl_client_projects.project_description',
    //         'tbl_client_projects.start_date',
    //         'tbl_client_projects.maturity_date',
    //         'tbl_client_projects.roi_type',
    //         'tbl_client_projects.roi_frequency',
    //         'tbl_client_projects.investee_roi_value',
    //         'tbl_client_projects.agency_roi_value',
    //         'tbl_client_projects.investment_term',
    //         'tbl_client_projects.payout_method',
    //         'tbl_client_projects.doc_id',
    //         'tbl_client_projects.doc_id2',

    //         // Investment & investor details (aliased)
    //         'tbl_investment.investment_date',
    //         'tbl_investment.amount',
    //         'tbl_investment.maturity_date AS investment_maturity_date',
    //         'investor.customer_name AS investor_name',
    //         'c.name AS country_name',
    //         'tbl_website.website_type',
    //         'tbl_website.website_url',


    //     ];

    //     $conditions = [
    //         'tbl_ethicb_profile.id' => $id,
    //         'tbl_ethicb_profile.status' => 0
    //     ];

    //     $result = $this->model->getJoinedData('tbl_ethicb_profile', $joins, $columns, $conditions);

    //     if (empty($result)) {
    //         return redirect()->to(base_url('investee'))->with('error', 'Investee not found.');
    //     }

    //     $investee = $result[0];
    //     $contacts = [];
    //     $projects = [];
    //     $investments = [];

    //     $seenContacts = [];
    //     $seenProjects = [];
    //     $seenInvestments = [];

    //    $contacts = null;
    //     $projects = null;
    //     $seenContacts = [];
    //     $seenProjects = [];

    //     foreach ($result as $row) {
    //         // Contact deduplication
    //         if (!is_null($row['name']) && !is_null($row['contact_email']) && !is_null($row['contact_no'])) {
    //             $contactKey = $row['name'] . '|' . $row['contact_email'] . '|' . $row['contact_no'];
    //             if (!isset($seenContacts[$contactKey])) {
    //                 $contacts[] = [
    //                     'name' => $row['name'],
    //                     'designation' => $row['designation'],
    //                     'email' => $row['contact_email'],
    //                     'contact_no' => $row['contact_no']
    //                 ];
    //                 $seenContacts[$contactKey] = true;
    //             }
    //         }

    //         // Project deduplication
    //         if (!is_null($row['project_name']) && !is_null($row['project_description'])) {
    //             $projectKey = $row['project_name'] . '|' . $row['start_date'];
    //             if (!isset($seenProjects[$projectKey])) {
    //                 $projects[] = [
    //                     'project_name'        => $row['project_name'],
    //                     'project_description' => $row['project_description'],
    //                     'start_date'          => $row['start_date'],
    //                     'maturity_date'       => $row['maturity_date'],
    //                     'roi_type'            => $row['roi_type'],
    //                     'roi_frequency'       => $row['roi_frequency'],
    //                     'investee_roi_value'  => $row['investee_roi_value'],
    //                     'agency_roi_value'    => $row['agency_roi_value'],
    //                     'investment_term'     => $row['investment_term'],
    //                     'payout_method'       => $row['payout_method'],
    //                     'doc_id'              => $row['doc_id'],
    //                     'doc_id2'             => $row['doc_id2']
    //                 ];
    //                 $seenProjects[$projectKey] = true;
    //             }
    //         }
    //     }

    //     // Ensure null if nothing valid was found
    //     $contacts = empty($contacts) ? null : $contacts;
    //     $projects = empty($projects) ? null : $projects;


    //         // Investment deduplication
    //         if (!empty($row['investment_date']) && !empty($row['investor_name'])) {
    //             $investmentKey = $row['investment_date'] . '|' . $row['investor_name'] . '|' . $row['project_name'] . '|' . $row['amount'];
    //             if (!isset($seenInvestments[$investmentKey])) {
    //                 $investments[] = [
    //                     'investment_date' => $row['investment_date'],
    //                     'investor_name'   => $row['investor_name'],
    //                     'project_name'    => $row['project_name'],
    //                     'amount'          => $row['amount'],
    //                     'maturity_date'   => $row['investment_maturity_date']
    //                 ];
    //                 $seenInvestments[$investmentKey] = true;
    //             }
    //         }
    //         $websites = [];
    //         $seenWebsites = [];

    //         foreach ($result as $row) {
    //             $websiteKey = $row['website_type'] . '|' . $row['website_url'];
    //             if (!isset($seenWebsites[$websiteKey])) {
    //                 $websites[] = [
    //                     'website_type' => $row['website_type'],
    //                     'website_url'  => $row['website_url']
    //                 ];
    //                 $seenWebsites[$websiteKey] = true;
    //             }

    //             // existing contact/project/investment logic...
    //         }


    //     return view('investment/investeeview', [
    //         'investee'   => $investee,
    //         'contacts'   => $contacts,
    //         'projects'   => $projects,
    //         'websites'    => $websites,
    //         'investments'=> $investments,
    //     ]);
    // }

    public function investeeview()
    {
        $id = $this->request->getGet('id');

        if (!$id) {
            return redirect()->back()->with('error', 'Missing investee ID.');
        }

        // Construct the URL with query string manually
        $url = base_url('api/investee_view_api?id=' . urlencode($id));

        // Make API call
        $response = $this->apiCall->get($url);

        $result = json_decode($response->getBody(), true);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message'] ?? 'Unable to fetch investee details.');
        }

        return view('investment/investeeview', [
            'investee'    => $result['data']['investee'],
            'contacts'    => $result['data']['contacts'] ?? [],
            'projects'    => $result['data']['projects'] ?? [],
            'investments' => $result['data']['investments'] ?? [],
            'websites'    => $result['data']['websites'] ?? [],
            'documents'    => $result['data']['documents'] ?? []
        ]);
    }

    // public function investeeedit()
    // {
    //     $lastRef = $this->model->getMaxFieldValue('tbl_ethicb_profile', 'reference_no', 'CLNT');

    //     if ($lastRef) {
    //         $lastNum = (int)substr($lastRef, 4); // Extract number from 'CLNT001'
    //         $nextRef = 'CLNT' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
    //     } else {
    //         $nextRef = 'CLNT001';
    //     }

    //     $id = $this->request->getGet('id');

    //     $joins = [
    //         'tbl_business_type' => 'tbl_business_type.id = tbl_ethicb_profile.business_id',
    //         'tbl_industry_type' => 'tbl_industry_type.id = tbl_ethicb_profile.industry_id',
    //         'tbl_customer_contacts' => 'tbl_customer_contacts.customer_id = tbl_ethicb_profile.id',
    //         'tbl_website w' => 'w.customer_id = tbl_ethicb_profile.id',
    //         'tbl_documents d' => 'd.customer_id = tbl_ethicb_profile.id',
    //         'tbl_countries c'=>'tbl_ethicb_profile.country=c.id',
    //         'tbl_bankdetails bank'=>'bank.profile_id =  tbl_ethicb_profile.profile_id'
    //     ];

    //     $columns = [
    //         'tbl_ethicb_profile.*',
    //         'tbl_business_type.business_name',
    //         'tbl_industry_type.industry_type',
    //         'tbl_customer_contacts.name',
    //         'tbl_customer_contacts.designation',
    //         'tbl_customer_contacts.email AS contact_email',
    //         'tbl_customer_contacts.contact_no',
    //         'tbl_customer_contacts.whatsapp_number',
    //         'w.website_type',
    //         'w.website_url',
    //         'd.doc_type',
    //         'd.document',
    //         'c.name as country_name',
    //         'bank.branch_name',
    //         'bank.acc_no',
    //         'bank.acc_name',
    //         'bank.swift_no'
    //     ];

    //     $conditions = ['tbl_ethicb_profile.id' => $id, 'tbl_ethicb_profile.status' => 0];

    //     $result = $this->model->getJoinedData('tbl_ethicb_profile', $joins, $columns, $conditions);

    //     if (empty($result)) {
    //         return redirect()->back()->with('error', 'Client not found.');
    //     }

    //     $contacts = [];
    //     $websites = [];
    //     $documents = [];

    //     foreach ($result as $row) {
    //         $contacts[] = [
    //             'name' => $row['name'],
    //             'designation' => $row['designation'],
    //             'email' => $row['contact_email'],
    //             'contact_no' => $row['contact_no'],
    //             'whatsapp_number'=>$row['whatsapp_number']
    //         ];

    //         $websites[] = [
    //             'website_type' => $row['website_type'],
    //             'website_url' => $row['website_url']
    //         ];

    //         $documents[] = [
    //             'doc_type' => $row['doc_type'],
    //             'document' => $row['document']
    //         ];
    //     }
    //     // Remove duplicates
    //     $contacts = array_map("unserialize", array_unique(array_map("serialize", $contacts)));
    //     $websites = array_map("unserialize", array_unique(array_map("serialize", $websites)));
    //     $documents = array_map("unserialize", array_unique(array_map("serialize", $documents)));
    //     $firstRow = $result[0];
    //     $investeeDetails = [
    //         'id' => $firstRow['id'],
    //         'customer_name' => $firstRow['customer_name'],
    //         'office_number' => $firstRow['office_number'],
    //         'email' => $firstRow['email'],
    //         'customer_subtype' => $firstRow['customer_subtype'],
    //         'registration_no' => $firstRow['registration_no'],
    //         'industry_id' => $firstRow['industry_id'],
    //         'business_id' => $firstRow['business_id'],
    //         'description' => $firstRow['description'],
    //         'building_no' => $firstRow['building_no'],
    //         'street_name' => $firstRow['street_name'],
    //         'district' => $firstRow['district'],
    //         'city' => $firstRow['city'],
    //         'country_name' => $firstRow['country_name'],
    //         'pincode' => $firstRow['pincode'],
    //         'reference_no' => $firstRow['reference_no'],
    //         'acc_name' => $firstRow['acc_name'] ?? '',
    //         'acc_no' => $firstRow['acc_no'] ?? '',
    //         'swift_no' => $firstRow['swift_no'] ?? '',
    //         'branch_name' => $firstRow['branch_name'] ?? '' ,
    //         'profile_id'=>$firstRow['profile_id']??''
    //     ];

    //     $industriesRaw = $this->model->get_specific_columns('tbl_industry_type', ['id', 'industry_type'], ['status' => 0]);
    //     $industries = array_map(function ($item) {
    //         return [
    //             'id' => $item['id'] ?? null,
    //             'industry_name' => $item['industry_type'] ?? ''
    //         ];
    //     }, $industriesRaw);

    //     $businessTypesRaw = $this->model->get_specific_columns('tbl_business_type', ['id', 'business_name'], ['status' => 0]);
    //     $businessTypes = array_map(function ($item) {
    //         return [
    //             'id' => $item['id'] ?? null,
    //             'business_name' => $item['business_name'] ?? ''
    //         ];
    //     }, $businessTypesRaw);
    //     return view('investment/investee_edit', [
    //         'industries' => $industries,
    //         'businessTypes' => $businessTypes,
    //         'investeeDetails' => $investeeDetails,
    //         'contacts' => $contacts,
    //         'websites' => $websites,
    //         'documents' => $documents
    //     ]);
    // }
    public function investeeedit()
    {
        $id = $this->request->getGet('id');
        if (!$id) {
            return redirect()->back()->with('error', 'Missing ID');
        }

        // Call API to get investee details
        $response = $this->apiCall->get(base_url('api/getInvesteeDetails?id=' . $id));
        $result = json_decode($response->getBody(), true);

        if (isset($result['error'])) {
            return redirect()->back()->with('error', $result['error']);
        }

        return view('investment/investee_edit', [
            'reference_no'    => $result['reference_no'],
            'investeeDetails' => $result['investeeDetails'],
            'contacts'        => $result['contacts'],
            'websites'        => $result['websites'],
            'documents'       => $result['documents'],
            'industries'      => $result['industries'],
            'businessTypes'   => $result['businessTypes']
        ]);
    }
    // public function submitEdit()
    // {
    //     helper(['form']);
    //     $request = $this->request;
    //     $investeeId = $this->request->getPost('investee_id');
    //     $profileId = $request->getPost('profile_id');

    //     // Step 1: Update tbl_profile
    //     $profileData = [
    //         'name' => $request->getPost('company_name'),
    //     ];
    //     $this->model->updateRecord('tbl_profile', $profileData, ['id' => $profileId]);
    //     // Step 2: Update tbl_ethicb_profile
    //     $investeeData = [
    //         'customer_name'      => $request->getPost('company_name'),
    //         'registration_no'    => $request->getPost('registration_number'),
    //         'dial_code'          => $request->getPost('countryCode'),
    //         'office_number'      => $request->getPost('officeNumber'),
    //         'email'              => $request->getPost('email'),
    //         'building_no'        => $request->getPost('building_no'),
    //         'street_name'        => $request->getPost('street_name'),
    //         'district'           => $request->getPost('district'),
    //         'city'               => $request->getPost('city'),
    //         'country'            => $request->getPost('country'),
    //         'pincode'            => $request->getPost('pincode'),
    //         'customer_subtype'   => $request->getPost('investee_type'),
    //         'industry_id'        => $request->getPost('industryType'),
    //         'business_id'        => $request->getPost('businessType'),
    //         'description'        => $request->getPost('description'),
    //         'ip_address'         => $request->getIPAddress(),
    //         'datetime'           => date('Y-m-d H:i:s'),
    //     ];

    //     $this->model->updateRecord('tbl_ethicb_profile', $investeeData, ['id' => $investeeId]);

    //     // Step 3: Update contacts (Delete old contacts and update or insert new ones)
    //     $names      = $request->getPost('contact_name');
    //     $designs    = $request->getPost('contact_designation');
    //     $emails     = $request->getPost('contact_email');
    //     $phones     = $request->getPost('contact_no');
    //     $whatsapp   = $request->getPost('whatsapp_number');
    //     $primaryIdx = $request->getPost('primary_contact');

    //     foreach ($names as $i => $name) {
    //         if (empty($name)) continue;
    //         $contactData = [
    //             'customer_id' => $investeeId,
    //             'name'        => $name,
    //             'designation' => $designs[$i] ?? '',
    //             'email'       => $emails[$i] ?? '',
    //             'contact_no'  => $phones[$i] ?? '',
    //             'whatsapp_number'=> $whatsapp[$i] ?? '',
    //             'is_primary'  => ((string)$i === (string)$primaryIdx) ? 1 : 0,
    //             'status'      => 1,
    //             'added_by'    => session()->get('user_id') ?? 1,
    //             'ip_address'  => $request->getIPAddress(),
    //             'date_time'   => date('Y-m-d H:i:s'),
    //         ];

    //         // Check if this contact already exists
    //         $existingContact = $this->model->get_specific_columns('tbl_customer_contacts', ['id'], ['customer_id' => $investeeId, 'name' => $name]);
    //         if (!empty($existingContact)) {
    //             // If exists, update it
    //             $this->model->updateRecord('tbl_customer_contacts', $contactData, ['id' => $existingContact[0]['id']]);
    //         } else {
    //             // If not exists, insert new
    //             $this->model->insert_to_tb('tbl_customer_contacts', $contactData);
    //         }
    //     }

    //     // Step 4: Update bank details (instead of delete, update the existing one)
    //     $bankData = [
    //         'name'          => $request->getPost('company_name'),
    //         'branch_name'   => $request->getPost('bank_name'),
    //         'acc_name'      => $request->getPost('account_holder_name'),
    //         'acc_no'        => $request->getPost('account_number'),
    //         'swift_no'      => $request->getPost('ifsc_swift_code'),
    //         'type'          => 2,
    //         'status'        => 0,
    //     ];

    //     // Check if bank details already exist
    //     $existingBankData = $this->model->get_specific_columns('tbl_bankdetails', ['id'], ['profile_id' => $profileId, 'type' => 2]);
    //     if (!empty($existingBankData)) {
    //         // If exists, update it
    //         $this->model->updateRecord('tbl_bankdetails', $bankData, ['id' => $existingBankData[0]['id']]);
    //     } else {
    //         // If not exists, insert new
    //         $this->model->insert_to_tb('tbl_bankdetails', $bankData);
    //     }

    //     // Step 5: Update websites (delete old, then update/insert new)
    //     $websiteTypes = $request->getPost('website_type');
    //     $websiteUrls  = $request->getPost('website_url');
    //     foreach ($websiteUrls as $i => $url) {
    //         if (empty($url)) continue;
    //         $websiteData = [
    //             'customer_id'   => $investeeId,
    //             'website_type'  => $websiteTypes[$i] ?? '',
    //             'website_url'   => $url,
    //             'added_by'      => session()->get('user_id') ?? 1,
    //             'ip_address'    => $request->getIPAddress(),
    //             'datetime'      => date('Y-m-d H:i:s'),
    //         ];

    //         // Check if website already exists
    //         $existingWebsite = $this->model->get_specific_columns('tbl_website', ['id'], ['customer_id' => $investeeId, 'website_url' => $url]);
    //         if (!empty($existingWebsite)) {
    //             // If exists, update it
    //             $this->model->updateRecord('tbl_website', $websiteData, ['id' => $existingWebsite[0]['id']]);
    //         } else {
    //             // If not exists, insert new
    //             $this->model->insert_to_tb('tbl_website', $websiteData);
    //         }
    //     }

    //     // Step 6: Handle document re-uploads (optional - if new docs added)
    //     $documents = $request->getFileMultiple('document');
    //     $docTypes  = $request->getPost('doc_type') ?? [];
    //     if (is_array($documents)) {
    //         foreach ($documents as $i => $file) {
    //             if ($file && $file->isValid() && !$file->hasMoved()) {
    //                 $newName = $file->getRandomName();
    //                 $file->move(WRITEPATH . 'uploads/documents/', $newName);

    //                 $docData = [
    //                     'customer_id' => $investeeId,
    //                     'doc_type'    => $docTypes[$i] ?? 3,
    //                     'document'    => $newName,
    //                     'added_by'    => session()->get('user_id') ?? 1,
    //                     'ip_address'  => $request->getIPAddress(),
    //                     'datetime'    => date('Y-m-d H:i:s'),
    //                     'status'      => 0,
    //                 ];

    //                 // Insert the document (no update record here, always insert new)
    //                 $this->model->insert_to_tb('tbl_documents', $docData);
    //             }
    //         }
    //     }

    //     return redirect()->to(base_url('investeelist'))->with('success', 'Investee updated successfully.');
    // }
    //     public function submitEdit($id)
    // {
    //     helper(['form', 'url']);

    //     $request = service('request');

    //     // Prepare the form data
    //     $postData = $request->getPost();
    //     $files = $request->getFiles();

    //     $multipart = [];

    //     // Add normal post fields
    //     foreach ($postData as $key => $value) {
    //         if (is_array($value)) {
    //             foreach ($value as $i => $v) {
    //                 $multipart[] = [
    //                     'name'     => $key . "[$i]",
    //                     'contents' => $v
    //                 ];
    //             }
    //         } else {
    //             $multipart[] = [
    //                 'name'     => $key,
    //                 'contents' => $value
    //             ];
    //         }
    //     }

    //     // Add files (multiple documents)
    //     if (isset($files['document']) && is_array($files['document'])) {
    //         foreach ($files['document'] as $i => $file) {
    //             if ($file->isValid() && !$file->hasMoved()) {
    //                 $multipart[] = [
    //                     'name'     => "document[$i]",
    //                     'contents' => fopen($file->getTempName(), 'r'),
    //                     'filename' => $file->getClientName()
    //                 ];
    //             }
    //         }
    //     }

    //     // Add doc_type[] if available
    //     if (!empty($postData['doc_type']) && is_array($postData['doc_type'])) {
    //         foreach ($postData['doc_type'] as $i => $type) {
    //             $multipart[] = [
    //                 'name'     => "doc_type[$i]",
    //                 'contents' => $type
    //             ];
    //         }
    //     }

    //     // Make the API call
    //     $client = \Config\Services::curlrequest();
    //     $apiUrl = base_url("api/updateInvesteeFormSubmit"); // Adjust the route if needed

    //     try {
    //         $response = $client->request('POST', $apiUrl, [
    //             'multipart' => $multipart
    //         ]);

    //         $body = json_decode($response->getBody(), true);

    //         if (isset($body['success']) && $body['success'] === true) {
    //             return redirect()->to(base_url('investeelist'))->with('success', 'Investee updated successfully!');
    //         } else {
    //             return redirect()->back()->with('error', $body['message'] ?? 'Update failed.');
    //         }
    //     } catch (\Exception $e) {
    //         return redirect()->back()->with('error', 'API Error: ' . $e->getMessage());
    //         dd($body);
    //     }
    // }
    // public function submitEdit($id)
    // {
    //     helper(['form', 'url']);

    //     $request = service('request');

    //     // Prepare the form data
    //     $postData = $request->getPost();
    //     $files = $request->getFiles();

    //     $multipart = [];

    //     // Add normal post fields
    //     foreach ($postData as $key => $value) {
    //         if (is_array($value)) {
    //             foreach ($value as $i => $v) {
    //                 $multipart[] = [
    //                     'name'     => $key . "[$i]",
    //                     'contents' => $v
    //                 ];
    //             }
    //         } else {
    //             $multipart[] = [
    //                 'name'     => $key,
    //                 'contents' => $value
    //             ];
    //         }
    //     }

    //     // Add files (multiple documents)
    //     if (isset($files['document']) && is_array($files['document'])) {
    //         foreach ($files['document'] as $i => $file) {
    //             if ($file->isValid() && !$file->hasMoved()) {
    //                 $multipart[] = [
    //                     'name'     => "document[$i]",
    //                     'contents' => fopen($file->getTempName(), 'r'),
    //                     'filename' => $file->getClientName()
    //                 ];
    //             }
    //         }
    //     }

    //     // Add doc_type[] if available
    //     if (!empty($postData['doc_type']) && is_array($postData['doc_type'])) {
    //         foreach ($postData['doc_type'] as $i => $type) {
    //             $multipart[] = [
    //                 'name'     => "doc_type[$i]",
    //                 'contents' => $type
    //             ];
    //         }
    //     }
    //     dd($multipart);
    //     // Make the API call
    //     $client = \Config\Services::curlrequest();
    //     $apiUrl = base_url("api/updateInvesteeFormSubmit");

    //     $response = $client->request('POST', $apiUrl, [
    //         'multipart' => $multipart
    //     ]);

    //     $body = json_decode($response->getBody(), true);

    //     if (isset($body['success']) && $body['success'] === true) {
    //         return redirect()->to(base_url('investeelist'))->with('success', 'Investee updated successfully!');
    //     } else {
    //         return redirect()->back()->with('error', $body['message'] ?? 'Update failed.');

    //     }
    // }
    // public function submitEdit($id)
    // {
    //     helper(['form', 'url']);

    //     $request = service('request');

    //     // Prepare the form data
    //     $postData = $request->getPost();
    //     $files = $request->getFiles();

    //     $multipart = [];

    //     // Add normal post fields, including array-type inputs like contact_name[], etc.
    //     foreach ($postData as $key => $value) {
    //         if (is_array($value)) {
    //             foreach ($value as $i => $v) {
    //                 $multipart[] = [
    //                     'name'     => $key . "[$i]",
    //                     'contents' => $v
    //                 ];
    //             }
    //         } else {
    //             $multipart[] = [
    //                 'name'     => $key,
    //                 'contents' => $value
    //             ];
    //         }
    //     }

    //     // Add uploaded documents
    //     if (isset($files['document']) && is_array($files['document'])) {
    //         foreach ($files['document'] as $i => $file) {
    //             if ($file->isValid() && !$file->hasMoved()) {
    //                 $multipart[] = [
    //                     'name'     => "document[$i]",
    //                     'contents' => fopen($file->getTempName(), 'r'),
    //                     'filename' => $file->getClientName()
    //                 ];
    //             }
    //         }
    //     }

    //     // Send API request
    //     $client = \Config\Services::curlrequest();
    //     $apiUrl = base_url("api/updateInvesteeFormSubmit");

    //     $response = $client->request('POST', $apiUrl, [
    //         'multipart' => $multipart
    //     ]);

    //     $body = json_decode($response->getBody(), true);

    //     if (isset($body['success']) && $body['success'] === true) {
    //         return redirect()->to(base_url('investeelist'))->with('success', 'Investee updated successfully!');
    //     } else {
    //         return redirect()->back()->with('error', $body['message'] ?? 'Update failed.');
    //     }
    // }

    // public function submitEdit($id)
    // {
    //     helper(['form', 'url']);

    //     $request = service('request');

    //     $postData = $request->getPost();
    //     $files = $request->getFiles();

    //     $multipart = [];

    //     // Handle normal post fields
    //     foreach ($postData as $key => $value) {
    //         if (is_array($value)) {
    //             foreach ($value as $i => $v) {
    //                 // If value is still array, convert to JSON string
    //                 if (is_array($v)) {
    //                     $v = json_encode($v);
    //                 }

    //                 $multipart[] = [
    //                     'name'     => "{$key}[{$i}]",
    //                     'contents' => (string) $v
    //                 ];
    //             }
    //         } else {
    //             $multipart[] = [
    //                 'name'     => $key,
    //                 'contents' => (string) $value
    //             ];
    //         }
    //     }

    //     // Handle document uploads with matching doc_type
    //     $documents = $files['document'] ?? [];
    //     $docTypes  = $postData['doc_type'] ?? [];

    //     if (is_array($documents)) {
    //         foreach ($documents as $i => $file) {
    //             if ($file->isValid() && !$file->hasMoved()) {
    //                 $multipart[] = [
    //                     'name'     => "document[$i]",
    //                     'contents' => fopen($file->getTempName(), 'r'),
    //                     'filename' => $file->getClientName()
    //                 ];

    //                 // Add corresponding doc_type if available
    //                 if (isset($docTypes[$i])) {
    //                     $multipart[] = [
    //                         'name'     => "doc_type[$i]",
    //                         'contents' => (string) $docTypes[$i]
    //                     ];
    //                 }
    //             }
    //         }
    //     }

    //     // Make the API call
    //     $client = \Config\Services::curlrequest();
    //     $apiUrl = base_url("api/updateInvesteeFormSubmit");

    //     $response = $client->request('POST', $apiUrl, [
    //         'multipart' => $multipart
    //     ]);

    //     $body = json_decode($response->getBody(), true);

    //     if (!empty($body['success'])) {
    //         return redirect()->to(base_url('investeelist'))->with('success', 'Investee updated successfully!');
    //     } else {
    //         return redirect()->back()->with('error', $body['message'] ?? 'Update failed.');
    //     }
    // }

    public function submitEdit($id)
    {
        try {
            $apiUrl = base_url('api/updateInvesteeFormSubmit');
            log_message('debug', 'API URL: ' . $apiUrl); // Debug the URL

            $response = $this->apiCall->post($apiUrl, [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            log_message('error', 'API call failed: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Connection error: Unable to update investee form. Please check your internet connection and try again.');
        }

        // Check for 'success' key
        if (!empty($result['success']) && $result['success'] === true) {
            return redirect()->to('investeelist')->with('success', $result['message']);
        } else {
            $errorMessage = $result['message'] ?? 'Update failed: Please verify all required fields are filled correctly and try again.';
            return redirect()->back()->withInput()->with('error', $errorMessage);
        }
    }




    // public function createproject($investee_id = null)
    // {
    //     if ($investee_id !== null) {
    //         // Get specific investee
    //         $investeeData = $this->model->get_specific_columns(
    //             'tbl_ethicb_profile',
    //             ['id', 'customer_name'],
    //             ['id' => $investee_id, 'status' => 0,'customer_type'=>1]
    //         );
    //         if (!empty($investeeData)) {
    //             $investee = $investeeData[0];

    //             // Get projects only for that investee
    //             $projects = $this->model->get_specific_columns(
    //                 'tbl_client_projects',
    //                 ['id', 'project_name'],
    //                 ['id' => $investee_id, 'status' => 0,]
    //             );
    //         } else {
    //             $investee = ['id' => null, 'customer_name' => 'Invalid Investee'];
    //             $projects = [];
    //         }

    //         return view('investment/createproject', [
    //             'investee' => $investee,
    //             'projects' => $projects,
    //             'showDropdown' => false
    //         ]);
    //     }

    //     // No investee_id passed - show all investees
    //     $investees = $this->model->get_specific_columns(
    //         'tbl_ethicb_profile',
    //         ['id', 'customer_name'],
    //         ['status' => 0,'customer_type'=>1]
    //     );

    //     // Show all projects
    //     $projects = $this->model->get_specific_columns(
    //         'tbl_client_projects',
    //         ['id', 'project_name', 'customer_id'],
    //         ['status' => 0]
    //     );

    //     return view('investment/createproject', [
    //         'investees' => $investees,
    //         'projects' => $projects,
    //         'showDropdown' => true
    //     ]);

    //     // If no investee_id is passed, show all investees
    //     $investees = $this->model->get_specific_columns(
    //         'tbl_ethicb_profile',
    //         ['investee_id', 'company_name'],
    //         ['status' => 0]
    //     );

    //     return view('investment/createproject', [
    //         'investees' => $investees,
    //         'showDropdown' => true
    //     ]);
    // }

    public function createproject($investee_id = null)
    {
        // API call to fetch project form data
        $response = $this->apiCall->get(base_url("api/getProjectFormData" . ($investee_id ? "/$investee_id" : "")));
        $result = json_decode($response->getBody(), true);

        return view('investment/createproject', $result);
    }
    public function storeproject()
    {
        try {
            // Send POST data to the API (normal form parameters)
            $response = $this->apiCall->post(base_url('api/storeProject'), [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'API call failed: ' . $e->getMessage());
        }

        // Redirect based on API response
        if (!empty($result['status']) && $result['status'] === 'success') {
            return redirect()->to('projectlist')->with('success', $result['message']);
        } else {
            return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Project submission failed');
        }
    }

    //    public function storeproject()
    //     {
    //         // Save main project data first
    //         $data = [
    //             'project_name'        => $this->request->getPost('project_name'),
    //             'project_description' => $this->request->getPost('project_description'),
    //             'customer_id'         => $this->request->getPost('investee_id'),
    //             'start_date'          => $this->request->getPost('start_date'),
    //             'maturity_date'       => $this->request->getPost('maturity_date'),
    //             'roi_date'            => $this->request->getPost('roi_date'),
    //             'roi_type'            => $this->request->getPost('roi_type'),
    //             'investee_roi_value'  => $this->request->getPost('investee_roi_value'),
    //             'roi_frequency'       => $this->request->getPost('roi_frequency'),
    //             'agency_roi_value'    => $this->request->getPost('agency_roi_value') ?? null,
    //             'investment_term'     => $this->request->getPost('investment_term'),
    //             'payout_method'       => $this->request->getPost('payout_method'),
    //             'added_by'            => session()->get('user_id') ?? 1,
    //             'status'              => 0
    //         ];

    //         $projectId=$this->model->insert_to_tb('tbl_client_projects', $data);
    //         // $projectId = $this->model->getInsertID();

    //         // Get all document types and files
    //         $docTypes = $this->request->getPost('document_type');
    //         $docFiles = $this->request->getFiles('document_file');

    //         if ($docTypes && $docFiles) {
    //             foreach ($docTypes as $index => $type) {
    //                 $file = $docFiles[$index] ?? null;

    //                 if ($file && $file->isValid() && !$file->hasMoved()) {
    //                     $filename = $file->getRandomName();
    //                     $file->move('uploads/documents/', $filename);

    //                     $documentData = [
    //                         'project_id'     => $projectId,
    //                         'document_type'  => $type,
    //                         'document'       => $filename,
    //                     ];
    //                     $this->model->insert_to_tb('tbl_documents', $documentData);
    //                 }
    //             }
    //         }
    //         return redirect()->to(site_url("projectsview?id={$projectId}"))
    //                  ->with('success', 'Project and documents added successfully!');

    //     }



    // vishnu

    // public function investmentform()
    // {
    //     // Get the last reference number manually (if needed)
    //     $lastRefNo = $this->model->getMaxFieldValue('tbl_investment', 'reference_no', 'INVST');

    // if (!empty($lastRefNo)) {
    //     $lastNumber = (int) filter_var($lastRefNo, FILTER_SANITIZE_NUMBER_INT);
    //     $nextRef = 'INVST' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
    // } else {
    //     $nextRef = 'INVST001';
    // }

    //     // Get only investors (customer_type = 0)
    //     $investors = $this->model->get_specific_columns(
    //         'tbl_ethicb_profile',
    //         ['id', 'customer_name'],
    //         ['status' => 0, 'customer_type' => 0]
    //     );

    //     // Get only clients (customer_type = 1)
    //     $clients = $this->model->get_specific_columns(
    //         'tbl_ethicb_profile',
    //         ['id', 'customer_name'],
    //         ['status' => 0, 'customer_type' => 1]
    //     );


    //     // Get distinct currencies from tbl_countries
    //     $currencies = $this->model->get_specific_columns(
    //         'tbl_countries',
    //         ['id','currency'],
    //         ['status' => 0] // Optional filter
    //     );


    //     return view('investment/createinvestment', [
    //         'investors' => $investors,
    //         'clients' => $clients,
    //         // 'projects' => $projects,
    //         'currencies'  => $currencies,
    //         'nextRef' => $nextRef
    //     ]);
    // }
    // public function getProjectsByClient()
    // {
    //     $clientId = $this->request->getGet('client_id');

    //     // Use your model method to fetch specific columns
    //     $columns = 'id, customer_id, start_date, maturity_date, project_name'; // add other columns you want to send
    //     $where = ['customer_id' => $clientId,
    //                 'status' => 0];

    //     $projects = $this->model->get_specific_columns('tbl_client_projects', $columns, $where);

    //     // Format dates safely
    //     foreach ($projects as &$project) {
    //         $project['start_date'] = !empty($project['start_date']) ? date('Y-m-d', strtotime($project['start_date'])) : null;
    //         $project['maturity_date'] = !empty($project['maturity_date']) ? date('Y-m-d', strtotime($project['maturity_date'])) : null;
    //     }

    //     return $this->response->setJSON($projects);
    // }
    public function getProjectsByClient()
    {
        $clientId = $this->request->getGet('client_id');

        // API endpoint URL (update with your actual API URL)
        $apiUrl = base_url("api/getProjectsByClient?client_id={$clientId}");

        $client = \Config\Services::curlrequest();

        try {
            $response = $client->get($apiUrl);
            $body = $response->getBody();
            $projects = json_decode($body, true);

            // Optional: ensure dates are properly formatted if needed
            foreach ($projects as &$project) {
                $project['start_date'] = !empty($project['start_date']) ? date('Y-m-d', strtotime($project['start_date'])) : null;
                $project['maturity_date'] = !empty($project['maturity_date']) ? date('Y-m-d', strtotime($project['maturity_date'])) : null;
            }

            return $this->response->setJSON($projects);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $e->getMessage()
            ])->setStatusCode(500);
        }
    }



    // public function investmentform()
    // {
    //     // API call to fetch form data
    //     $response = $this->apiCall->get(base_url('api/getInvestmentFormData'));
    //     $result = json_decode($response->getBody(), true);

    //     $projects = [];

    //     // Load projects for the first client (optional/default behavior)
    //     if (!empty($result['clients'])) {
    //         $defaultClientId = $result['clients'][0]['id'];

    //         // Get projects from model directly
    //         $projects = $this->model->get_specific_columns(
    //             'tbl_client_projects',
    //             'id, customer_id, start_date, maturity_date, project_name',
    //             ['customer_id' => $defaultClientId, 'status' => 0]
    //         );

    //         // Format dates
    //         foreach ($projects as &$project) {
    //             $project['start_date'] = !empty($project['start_date']) ? date('Y-m-d', strtotime($project['start_date'])) : null;
    //             $project['maturity_date'] = !empty($project['maturity_date']) ? date('Y-m-d', strtotime($project['maturity_date'])) : null;
    //         }
    //     }

    //     return view('investment/createinvestment', [
    //         'nextRef'    => $result['reference_no'],
    //         'investors'  => $result['investors'],
    //         'clients'    => $result['clients'],
    //         'currencies' => $result['currencies'],
    //         'projects'   => $projects  // <-- include projects here
    //     ]);
    // }

    public function investmentform()
    {
        // API call to fetch form data
        $response = $this->apiCall->get(base_url('api/getInvestmentFormData'));
        $result = json_decode($response->getBody(), true);

        return view('investment/createinvestment', [
            'nextRef'    => $result['reference_no'],
            'investors'  => $result['investors'],
            'clients'    => $result['clients'],
            'currencies' => $result['currencies']
        ]);
    }

    // public function investmentformsubmit()
    // {
    //     try {
    //         // Prepare multipart data for file uploads
    //         $multipart = [];

    //         // Include all POST form fields
    //         foreach ($this->request->getPost() as $key => $value) {
    //             $multipart[] = [
    //                 'name' => $key,
    //                 'contents' => $value
    //             ];
    //         }

    //         // Single agreement file
    //         $agreementDoc = $this->request->getFile('agreement_doc');
    //         if ($agreementDoc && $agreementDoc->isValid()) {
    //             $multipart[] = [
    //                 'name'     => 'agreement_doc',
    //                 'contents' => fopen($agreementDoc->getTempName(), 'r'),
    //                 'filename' => $agreementDoc->getName()
    //             ];
    //         }

    //         // Multiple additional documents
    //         $additionalDocs = $this->request->getFileMultiple('additional_docs');
    //         if (!empty($additionalDocs)) {
    //             foreach ($additionalDocs as $doc) {
    //                 if ($doc->isValid()) {
    //                     $multipart[] = [
    //                         'name'     => 'additional_docs[]',
    //                         'contents' => fopen($doc->getTempName(), 'r'),
    //                         'filename' => $doc->getName()
    //                     ];
    //                 }
    //             }
    //         }

    //         // Make API call
    //         $response = $this->apiCall->request('POST', base_url('api/submit-investment'), [
    //             'multipart' => $multipart
    //         ]);

    //         $result = json_decode($response->getBody(), true);
    //     } catch (\Exception $e) {
    //         return redirect()->back()->with('error', 'API call failed: ' . $e->getMessage());
    //     }

    //     if (!empty($result['status']) && $result['status'] === true) {
    //         return redirect()->to('listinvestment')->with('success', $result['message']);
    //     } else {
    //         return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Add investment failed');
    //     }
    // }

    // public function investmentformsubmit()
    // {
    //     try {
    //         $response = $this->apiCall->post(base_url('api/submit-investment-form'), [
    //             'form_params' => $this->request->getPost()
    //         ]);

    //         $result = json_decode($response->getBody(), true);
    //     } catch (\Exception $e) {
    //         return redirect()->back()->with('error', 'API call failed: ' . $e->getMessage());
    //     }

    //     if (!empty($result['status']) && $result['status'] === true) {
    //         return redirect()->to('listinvestment')->with('success', $result['message']);
    //     } else {
    //         return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Add investment failed');
    //     }
    // }
    public function investmentformsubmit()
    {
        try {
            $response = $this->apiCall->post(base_url('api/submitInvestmentForm'), [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'API call failed: ' . $e->getMessage());
        }

        if (!empty($result['status']) && $result['status'] === true) {
            return redirect()->to('investmentlist')->with('success', $result['message']);
        } else {
            $errorMessage = $result['message'] ?? 'Failed to submit investment. Please check all required fields and try again.';
            return redirect()->back()->withInput()->with('error', $errorMessage);
        }
    }

    //    public function investmentformsubmit()
    // {
    //     // Handle file uploads
    //     $agreementDoc = $this->request->getFile('agreement_doc');
    //     $additionalDocs = $this->request->getFiles('additional_docs');

    //     // Move agreement document to uploads directory
    //     $agreementFileName = '';
    //     if ($agreementDoc && $agreementDoc->isValid() && !$agreementDoc->hasMoved()) {
    //         $agreementFileName = $agreementDoc->getRandomName();
    //         $agreementDoc->move('uploads/investments', $agreementFileName);
    //     }

    //     // Move additional documents
    //     $additionalDocNames = [];
    //     if (!empty($additionalDocs)) {
    //         foreach ($additionalDocs['additional_docs'] as $doc) {
    //             if ($doc->isValid() && !$doc->hasMoved()) {
    //                 $docName = $doc->getRandomName();
    //                 $doc->move('uploads/investments', $docName);
    //                 $additionalDocNames[] = $docName;
    //             }
    //         }
    //     }

    //     // Get form data
    //     $investmentData = [
    //         'reference_no'           => $this->request->getPost('reference_no'),
    //         'investment_date'       => $this->request->getPost('investment_date'),
    //         'investor_id'           => $this->request->getPost('investor_id'),
    //         'client_id'             => $this->request->getPost('investee_id'),
    //         'project_id'            => $this->request->getPost('project_id'),
    //         'maturity_date'         => $this->request->getPost('matured_date'),
    //         'currency'              => $this->request->getPost('currency'),
    //         'amount'                => $this->request->getPost('amount'),
    //         'conversion_rate'       => $this->request->getPost('conversion_rate') ?: null,
    //         'total_amount'          => $this->request->getPost('total_amount'),
    //         'payment_status'        => $this->request->getPost('payment_status'),
    //         'paid_amount'           => $this->request->getPost('paid_amount') ?: null,
    //         'next_payment_date'     => $this->request->getPost('next_payment_date') ?: null,
    //         'balance_amount'         => $this->request->getPost('balance_amount') ?: null,
    //         'doc_id'    => $agreementFileName,
    //         'doc_id2'   => json_encode($additionalDocNames),
    //         'status'                => 0,
    //         'added_by'              => session()->get('user_id') ?? 1,
    //         'ip_address'            => $this->request->getIPAddress(),
    //         'date_time'             => date('Y-m-d H:i:s')
    //     ];

    //     // Save to database
    //     $investmentId = $this->model->insert_to_tb('tbl_investment', $investmentData);
    //     if ($investmentId) {
    //         // Insert agreement document into tbl_documents
    //         if (!empty($agreementFileName)) {
    //             $this->model->insert_to_tb('tbl_documents', [
    //                 'investment_id' => $investmentId,
    //                 'datetime'      => date('Y-m-d H:i:s'),  // Store the current datetime
    //                 'ip_address'    => $this->request->getIPAddress(),  // Store IP address of the uploader
    //                 'added_by'      => session()->get('user_id') ?? 1,  // Get the user ID or default to 1
    //                 'status'         => 0,  // Assuming 0 = active
    //                 'doc_type'       => 2,  // 2 = Agreement document type
    //                 'document'       => $agreementFileName  // Store the document name
    //             ]);
    //         }

    //         // Insert each additional document into tbl_documents
    //         if (!empty($additionalDocNames)) {
    //             foreach ($additionalDocNames as $docName) {
    //                 $this->model->insert_to_tb('tbl_documents', [
    //                     'investment_id' => $investmentId,
    //                     'datetime'      => date('Y-m-d H:i:s'),  // Store the current datetime
    //                     'ip_address'    => $this->request->getIPAddress(),  // Store IP address of the uploader
    //                     'added_by'      => session()->get('user_id') ?? 1,  // Get the user ID or default to 1
    //                     'status'         => 0,  // Assuming 0 = active
    //                     'doc_type'       => 3,  // 3 = Other document type
    //                     'document'       => $docName  // Store the document name
    //                 ]);
    //             }
    //         }



    //         return redirect()->to('investmentlist')->with('success', 'Investment added successfully.');
    //     } else {
    //         return redirect()->back()->with('error', 'Failed to add investment.');
    //     }
    // }

    public function byInvestee($investeeId)
    {
        // Get projects for dropdown
        $projects = $this->model->get_specific_columns(
            'tbl_client_projects',
            ['id', 'project_name', 'investee_id'],
            ['status' => 0, 'investee_id' => $investeeId]
        );
        return $this->response->setJSON($projects);
    }
    public function byProject($projectId)
    {
        $roiTerms = $this->model->get_specific_columns(
            'tbl_client_projects',
            ['id',  'start_date', 'maturity_date', 'roi_type', 'investee_roi_value', 'roi_frequency', 'agency_roi_value', 'investment_term', 'payout_method'], // Add whatever columns you need
            ['id' => $projectId]
        );

        return $this->response->setJSON($roiTerms);
    }

    // public function investmentlist()
    // {
    //     // Get filter parameters
    //     $search = $this->request->getGet('search');
    //     $status = $this->request->getGet('status');
    //     $maturityStatus = $this->request->getGet('maturity_status');
    //     $paymentStatus = $this->request->getGet('payment_status');
    //     $currency = $this->request->getGet('currency');
    //     $roiType = $this->request->getGet('roi_type');
    //     $fromDate = $this->request->getGet('from_date');
    //     $toDate = $this->request->getGet('to_date');

    //     // Pagination parameters
    //     $rows_per_page = 10;
    //     $currentPage = ($this->request->getGet('page-nr') ?? 1);
    //     $start = ($currentPage - 1) * $rows_per_page;

    //     // Set up table and joins
    //     $mainTable = 'tbl_investment invmts';
    //     $joins = [
    //         'tbl_ethicb_profile AS investor' => 'investor.id = invmts.investor_id AND investor.customer_type = 0',
    //         'tbl_ethicb_profile AS investee' => 'investee.id = invmts.client_id AND investee.customer_type = 1',
    //         'tbl_client_projects AS pjct'    => 'pjct.id = invmts.project_id',
    //     ];

    //     // Define columns to select
    //     $columns = [
    //         'invmts.*',
    //         'pjct.project_name',
    //         'pjct.payout_method',
    //         'pjct.roi_type',
    //         'pjct.roi_date',
    //         'pjct.roi_frequency',
    //         'pjct.id AS project_id',
    //         'pjct.investee_roi_value',
    //         'pjct.agency_roi_value',
    //         '(pjct.investee_roi_value - pjct.agency_roi_value) AS roi_difference',
    //         'pjct.maturity_date as project_maturity_date',

    //         // Investor (EthicB profile)
    //         'investor.id AS investor_id',
    //         'investor.customer_name AS investor_name',
    //         'investor.office_number AS investor_contact',

    //         // Client (EthicB profile)
    //         'investee.id AS investee_id',
    //         'investee.customer_name AS investee_name',
    //         'investee.office_number AS investee_contact',
    //     ];

    //     // Base conditions
    //     $conditions = [];
    //     $conditions['invmts.status'] = ($status !== null && $status !== '') ? $status : 0;

    //     // Apply standard filters
    //     if ($currency) $conditions['invmts.currency'] = $currency;
    //     if ($fromDate) $conditions['invmts.investment_date >='] = $fromDate;
    //     if ($toDate) $conditions['invmts.investment_date <='] = $toDate;
    //     if ($roiType) $conditions['pjct.roi_type'] = $roiType;

    //     // Get total count for pagination
    //     $investmentsCount = $this->model->getJoinedData(
    //         $mainTable,
    //         $joins,
    //         'COUNT(invmts.id) as total_count',
    //         $conditions,
    //         'row'
    //     );

    //     $totalItems = (int) ($investmentsCount['total_count'] ?? 0);
    //     $totalPages = ceil($totalItems / $rows_per_page);

    //     // Ensure currentPage doesn't exceed totalPages
    //     if ($currentPage > $totalPages && $totalPages > 0) {
    //         $currentPage = $totalPages;
    //         $start = ($currentPage - 1) * $rows_per_page;
    //     }

    //     // Get paginated investments
    //     $investments = $this->model->getJoinedDataPagination(
    //         $mainTable,
    //         $joins,
    //         $columns,
    //         $conditions,
    //         'array',
    //         '',
    //         ['invmts.id' => 'DESC'],
    //         $rows_per_page,
    //         $start
    //     );

    //     // Apply additional filters in PHP
    //     $filteredInvestments = $investments;

    //     if (!empty($investments)) {
    //         // Apply search filter if provided
    //         if (!empty($search)) {
    //             $tempInvestments = [];
    //             $search = strtolower($search);

    //             foreach ($investments as $investment) {
    //                 // Check if search term exists in investor name, investee name, or project name
    //                 if (
    //                     stripos(strtolower($investment['investor_name'] ?? ''), $search) !== false ||
    //                     stripos(strtolower($investment['investee_name'] ?? ''), $search) !== false ||
    //                     stripos(strtolower($investment['project_name'] ?? ''), $search) !== false
    //                 ) {
    //                     $tempInvestments[] = $investment;
    //                 }
    //             }

    //             $filteredInvestments = $tempInvestments;
    //         }

    //         // Apply maturity status filter
    //         if (!empty($maturityStatus)) {
    //             $today = date('Y-m-d');
    //             $tempInvestments = [];

    //             foreach ($filteredInvestments as $investment) {
    //                 $isMatured = isset($investment['maturity_date']) && $investment['maturity_date'] < $today;

    //                 if ($maturityStatus === 'matured' && $isMatured) {
    //                     $tempInvestments[] = $investment;
    //                 } else if ($maturityStatus === 'active' && !$isMatured) {
    //                     $tempInvestments[] = $investment;
    //                 }
    //             }

    //             $filteredInvestments = $tempInvestments;
    //         }

    //         // Apply payment status filter
    //         if (!empty($paymentStatus)) {
    //             $tempInvestments = [];

    //             foreach ($filteredInvestments as $investment) {
    //                 $isFullyPaid = !empty($investment['payment_status']) && $investment['payment_status'] === '1';

    //                 if ($paymentStatus === 'fully_paid' && $isFullyPaid) {
    //                     $tempInvestments[] = $investment;
    //                 } else if ($paymentStatus === 'partially_paid' && !$isFullyPaid) {
    //                     $tempInvestments[] = $investment;
    //                 }
    //             }

    //             $filteredInvestments = $tempInvestments;
    //         }
    //     }


    //     return view('investment/investment_list', [
    //         'investments' => $filteredInvestments,
    //         'search' => $search,
    //         'status' => $status,
    //         'maturity_status' => $maturityStatus,
    //         'payment_status' => $paymentStatus,
    //         'currency' => $currency,
    //         'roi_type' => $roiType,
    //         'from_date' => $fromDate,
    //         'to_date' => $toDate,
    //         'totalPages' => $totalPages,
    //         'page' => $currentPage,
    //         'itemsPerPage' => $rows_per_page
    //     ]);
    // }


    // public function investmentlist()
    // {
    //     // Get filter parameters
    //     $search = $this->request->getGet('search');
    //     $status = $this->request->getGet('status');
    //     $maturityStatus = $this->request->getGet('maturity_status');
    //     $maturityRange = $this->request->getGet('maturity_range'); // 👈 Add this
    //     $paymentStatus = $this->request->getGet('payment_status');
    //     $currency = $this->request->getGet('currency');
    //     $roiType = $this->request->getGet('roi_type');
    //     $fromDate = $this->request->getGet('from_date');
    //     $toDate = $this->request->getGet('to_date');

    //     // Pagination
    //     $rows_per_page = 10;
    //     $currentPage = (int)($this->request->getGet('page-nr') ?? 1);
    //     $start = ($currentPage - 1) * $rows_per_page;
    //     $today = date('Y-m-d');

    //     // Base table and joins
    //     $mainTable = 'tbl_investment invmts';
    //     $joins = [
    //         'tbl_ethicb_profile AS investor' => 'investor.id = invmts.investor_id AND investor.customer_type = 0',
    //         'tbl_ethicb_profile AS investee' => 'investee.id = invmts.client_id AND investee.customer_type = 1',
    //         'tbl_client_projects AS pjct'    => 'pjct.id = invmts.project_id',
    //     ];

    //     $columns = [
    //         'invmts.*',
    //         'pjct.project_name',
    //         'pjct.payout_method',
    //         'pjct.roi_type',
    //         'pjct.roi_date',
    //         'pjct.roi_frequency',
    //         'pjct.id AS project_id',
    //         'pjct.investee_roi_value',
    //         'pjct.agency_roi_value',
    //         '(pjct.investee_roi_value - pjct.agency_roi_value) AS roi_difference',
    //         'pjct.maturity_date as project_maturity_date',

    //         'investor.id AS investor_id',
    //         'investor.customer_name AS investor_name',
    //         'investor.office_number AS investor_contact',

    //         'investee.id AS investee_id',
    //         'investee.customer_name AS investee_name',
    //         'investee.office_number AS investee_contact',
    //     ];

    //     // WHERE conditions
    //     $conditions = [];
    //     $conditions['invmts.status'] = ($status !== null && $status !== '') ? $status : 0;

    //     if ($currency) $conditions['invmts.currency'] = $currency;
    //     if ($fromDate) $conditions['invmts.investment_date >='] = $fromDate;
    //     if ($toDate) $conditions['invmts.investment_date <='] = $toDate;
    //     if ($roiType) $conditions['pjct.roi_type'] = $roiType;

    //     // ✅ Filter for maturity_range=next30
    //     if ($maturityRange === 'next30') {
    //         $next30Days = date('Y-m-d', strtotime('+30 days'));
    //         $conditions['invmts.maturity_date >='] = $today;
    //         $conditions['invmts.maturity_date <='] = $next30Days;
    //         $conditions['invmts.status'] = 0; // Ensure only active investments
    //     }

    //     // Initial DB fetch
    //     $investments = $this->model->getJoinedDataPagination(
    //         $mainTable,
    //         $joins,
    //         $columns,
    //         $conditions,
    //         'array',
    //         '',
    //         ['invmts.id' => 'DESC']
    //     );

    //     // PHP-level filters
    //     $filteredInvestments = [];

    //     foreach ($investments as $investment) {
    //         $matches = true;

    //         // Search
    //         if (!empty($search)) {
    //             $searchLower = strtolower($search);
    //             $matches = (
    //                 stripos(strtolower($investment['investor_name'] ?? ''), $searchLower) !== false ||
    //                 stripos(strtolower($investment['investee_name'] ?? ''), $searchLower) !== false ||
    //                 stripos(strtolower($investment['project_name'] ?? ''), $searchLower) !== false
    //             );
    //         }

    //         // Maturity status (only applied if not using maturity_range=next30)
    //         if ($matches && !empty($maturityStatus) && $maturityRange !== 'next30') {
    //             $isMatured = isset($investment['maturity_date']) && $investment['maturity_date'] < $today;
    //             if ($maturityStatus === 'matured' && !$isMatured) $matches = false;
    //             if ($maturityStatus === 'active' && $isMatured) $matches = false;
    //         }

    //         // Payment status
    //         if ($matches && !empty($paymentStatus)) {
    //             $isFullyPaid = isset($investment['balance_amount']) && ($investment['balance_amount'] == 0 || $investment['balance_amount'] === null);

    //             if ($paymentStatus === 'fully_paid' && !$isFullyPaid) {
    //                 $matches = false;
    //             }

    //             if ($paymentStatus === 'partially_paid' && $isFullyPaid) {
    //                 $matches = false;
    //             }
    //         }


    //         if ($matches) {
    //             $filteredInvestments[] = $investment;
    //         }
    //     }

    //     // Count and paginate
    //     $totalFiltered = count($filteredInvestments);
    //     $totalPages = ceil($totalFiltered / $rows_per_page);
    //     if ($currentPage > $totalPages && $totalPages > 0) {
    //         $currentPage = $totalPages;
    //         $start = ($currentPage - 1) * $rows_per_page;
    //     }

    //     $paginatedInvestments = array_slice($filteredInvestments, $start, $rows_per_page);

    //     return view('investment/investment_list', [
    //         'investments' => $paginatedInvestments,
    //         'search' => $search,
    //         'status' => $status,
    //         'maturity_status' => $maturityStatus,
    //         'maturity_range' => $maturityRange, // pass to view
    //         'payment_status' => $paymentStatus,
    //         'currency' => $currency,
    //         'roi_type' => $roiType,
    //         'from_date' => $fromDate,
    //         'to_date' => $toDate,
    //         'totalPages' => $totalPages,
    //         'page' => $currentPage,
    //         'itemsPerPage' => $rows_per_page,
    //         'start_index' => $start,
    //     ]);
    // }



    public function investmentlist()
    {
        // Collect filter parameters from GET
        $search = $this->request->getGet('search');
        $status = $this->request->getGet('status');
        $maturityStatus = $this->request->getGet('maturity_status');
        $maturityRange = $this->request->getGet('maturity_range');
        $paymentStatus = $this->request->getGet('payment_status');
        $currency = $this->request->getGet('currency');
        $roiType = $this->request->getGet('roi_type');
        $fromDate = $this->request->getGet('from_date');
        $toDate = $this->request->getGet('to_date');
        $pageNr = $this->request->getGet('page-nr') ?? 1;

        // API Call
        $response = $this->apiCall->get(base_url('api/getInvestmentList'), [
            'query' => [
                'search' => $search,
                'status' => $status,
                'maturity_status' => $maturityStatus,
                'maturity_range' => $maturityRange,
                'payment_status' => $paymentStatus,
                'currency' => $currency,
                'roi_type' => $roiType,
                'from_date' => $fromDate,
                'to_date' => $toDate,
                'page-nr' => $pageNr,
            ]
        ]);

        $result = json_decode($response->getBody(), true);

        return view('investment/investment_list', [
            'investments' => $result['investmentData'] ?? [],
            'totalPages' => $result['totalPages'] ?? 1,
            'page' => $result['currentPage'] ?? 1,
            'itemsPerPage' => $result['rowsPerPage'] ?? 10,
            'search' => $result['search'] ?? '',
            'status' => $status,
            'maturity_status' => $maturityStatus,
            'maturity_range' => $maturityRange,
            'payment_status' => $paymentStatus,
            'currency' => $currency,
            'roi_type' => $roiType,
            'from_date' => $fromDate,
            'to_date' => $toDate,
        ]);
    }



    // public function delete_investment($id)
    // {
    //     $conditions = ['id' => $id];
    //     $data = ['status' => 1];

    //     $result = $this->model->updateRecord('tbl_investment', $data, $conditions);

    //     if ($result) {
    //         return $this->response->setJSON(['success' => true]);
    //     } else {
    //         return $this->response->setJSON(['success' => false]);
    //     }
    // }
    //     public function investmentreport()
    // {
    //     // Table and joins
    //     $mainTable = 'tbl_investment AS invmts';

    //     $joins = [
    //         'tbl_client_projects AS pjct' => 'pjct.id = invmts.project_id',
    //         'tbl_ethicb_profile AS investor' => 'investor.id = invmts.investor_id AND investor.customer_type = 0',
    //         'tbl_ethicb_profile AS investee' => 'investee.id = invmts.client_id AND investee.customer_type = 1',
    //         'tbl_roi_collections AS roi' => 'roi.investment_id = invmts.id'
    //     ];

    //     $columns = [
    //         'invmts.*',
    //         'investor.customer_name AS investor_name',
    //         'investee.customer_name AS investee_name',
    //         'pjct.investment_term AS investment_term',
    //         'pjct.investee_roi_value AS investee_roi_value',
    //         'pjct.roi_type AS roi_type',
    //         'roi.roi_date AS roi_date'
    //     ];

    //     $conditions = ['invmts.status' => 0];

    //     $data = $this->model->getJoinedDataPagination(
    //         $mainTable,
    //         $joins,
    //         $columns,
    //         $conditions,
    //         'array',
    //         '',
    //         ['invmts.id' => 'DESC']
    //     );

    //         // Get summary statistics
    //         $totalInvestments = $this->model->db->table($mainTable)
    //             ->where('status', 0)
    //             ->countAllResults();

    //         $totalAmount = $this->model->db->table($mainTable)
    //             ->select('SUM(total_amount) as total')
    //             ->where('status', 0)
    //             ->get()
    //             ->getRowArray();

    //         $active_investments = $this->model->db->table($mainTable)
    //             ->where('status', 0)
    //             ->where('maturity_date >', date('Y-m-d'))
    //             ->countAllResults();

    //         $overdue_payments = $this->model->db->table($mainTable)
    //             ->where('status', 0)
    //             ->where('maturity_date <', date('Y-m-d'))
    //             ->countAllResults();



    //         return view('investment/investment_report', [
    //             'investments' => $data,
    //             'totalInvestments' => $totalInvestments,
    //             'totalAmount' => $totalAmount['total'] ?? 0,
    //             'active_investments' => $active_investments,
    //             'overdue_payments' => $overdue_payments,

    //         ]);
    //     }

    public function investmentreport()
    {
        try {
            $response = $this->apiCall->get(base_url('api/investmentreport'));
            $result = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'API Error: ' . $e->getMessage());
        }

        if (!empty($result['status'])) {
            return view('investment/investment_report', [
                'investments' => $result['data']['investments'],
                'totalInvestments' => $result['data']['total_investments'],
                'totalAmount' => $result['data']['total_amount'],
                'active_investments' => $result['data']['active_investments'],
                'overdue_payments' => $result['data']['overdue_payments'],
            ]);
        } else {
            return redirect()->back()->with('error', $result['message'] ?? 'Failed to load report');
        }
    }
    public function investmentview()
    {
        $id = $this->request->getGet('id');
        if (!$id || !is_numeric($id)) {
            return redirect()->to('investmentlist')->with('error', 'Invalid investment ID.');
        }

        try {
            $response = $this->apiCall->get(base_url("api/investmentview?id=$id"));
            $result = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return redirect()->to('investmentlist')->with('error', 'API Error: ' . $e->getMessage());
        }

        if (!empty($result['status'])) {
            return view('investment/investment_view', [
                'investment' => $result['data']['investment'],
                'agreementDoc' => $result['data']['agreementDoc'],
                'additionalDocs' => $result['data']['additionalDocs']
            ]);
        } else {
            return redirect()->to('investmentlist')->with('error', $result['message'] ?? 'Unable to fetch investment.');
        }
    }
    public function delete_investment()
    {
        $id = $this->request->getPost('id');

        if (empty($id)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Invalid request. ID is missing.'
            ]);
        }

        // Call API using GET request with ID as query param
        $response = $this->apiCall->get(base_url('api/deleteInvestment'), [
            'query' => [
                'id' => $id
            ]
        ]);

        $result = json_decode($response->getBody(), true);

        return $this->response->setJSON($result);
    }


    // public function investmentedit()
    // {
    //     $id = $this->request->getGet('id');
    //     // Validate the ID
    //     if (!$id || !is_numeric($id)) {
    //         return redirect()->to('investmentlist')->with('error', 'Invalid investment ID.');
    //     }

    //     // Define the main table and joins
    //     $mainTable = 'tbl_investment';
    //     $joins = [
    //         'tbl_ethicb_profile AS investor' => 'investor.id = tbl_investment.investor_id',
    //         'tbl_ethicb_profile AS investee' => 'investee.id = tbl_investment.client_id',
    //     ];

    //     // Select columns
    //     $columns = 'tbl_investment.*, investor.customer_name AS investor_name, investee.customer_name AS investee_name';

    //     // Conditions for fetching the investment
    //     $conditions = [
    //         'tbl_investment.id' => $id,
    //         'tbl_investment.status' => 0
    //     ];

    //     // Fetch investment with joins
    //     $investment = $this->model->getJoinedData($mainTable, $joins, $columns, $conditions, 'row');

    //     if (empty($investment)) {
    //         return redirect()->to('investmentlist')->with('error', 'Investment not found.');
    //     }

    //     // ✅ Get only active clients (customer_type = 1)
    //     $clients = $this->model->get_specific_columns(
    //         'tbl_ethicb_profile',
    //         ['id', 'customer_name'],
    //         ['status' => 0, 'customer_type' => 1]
    //     );

    //     // ✅ Get only active investors (you can optionally filter by customer_type = 2)
    //     $investors = $this->model->get_specific_columns(
    //         'tbl_ethicb_profile',
    //         ['id', 'customer_name'],
    //         ['status' => 0, 'customer_type' => 0] // Assuming 2 = Investor
    //     );


    //     // Get active projects
    //     $projects = $this->model->get_specific_columns('tbl_client_projects', ['id', 'project_name'], ['status' => 0]);

    //     // Get active currencies
    //     $currencies = $this->model->get_specific_columns(
    //         'tbl_countries',
    //         ['id', 'currency'],
    //         ['status' => 0]
    //     );

    //     // Fetch documents for the investment
    //     $documents = $this->model->get_specific_columns(
    //         'tbl_documents',
    //         ['doc_type', 'document'],
    //         ['investment_id' => $id, 'status' => 0]
    //     );

    //     // Separate documents
    //     $agreement_doc = null;
    //     $additional_docs = [];

    //     foreach ($documents as $doc) {
    //         if (!isset($doc['doc_type']) || !isset($doc['document'])) {
    //             continue;
    //         }

    //         if ($doc['doc_type'] == 2) {
    //             $agreement_doc = $doc;
    //         } elseif ($doc['doc_type'] == 3) {
    //             $additional_docs[] = $doc;
    //         }
    //     }

    //     // Pass all data to the view
    //     return view('investment/investment_edit', [
    //         'investment'       => $investment,
    //         'clients'          => $clients,
    //         'investors'        => $investors,
    //         'currencies'       => $currencies,
    //         'projects'         => $projects,
    //         'agreement_doc'    => $agreement_doc,
    //         'additional_docs'  => $additional_docs
    //     ]);
    // }
    public function investmentedit()
    {
        $id = $this->request->getGet('id');

        if (!$id || !is_numeric($id)) {
            return redirect()->to('investmentlist')->with('error', 'Invalid investment ID.');
        }

        try {
            $response = $this->apiCall->get(base_url('api/getEditInvestment'), [
                'query' => ['id' => $id]
            ]);

            $result = json_decode($response->getBody(), true);

            if (!$result['status']) {
                return redirect()->to('investmentlist')->with('error', $result['message'] ?? 'Failed to fetch investment.');
            }

            return view('investment/investment_edit', [
                'investment' => $result['investment'],
                'clients' => $result['clients'] ?? [],
                'investors' => $result['investors'] ?? [],
                'currencies' => $result['currencies'] ?? [],
                'projects' => $result['projects'] ?? [],
                'agreement_doc' => $result['agreement_doc'] ?? null,
                'additional_docs' => $result['additional_docs'] ?? []
            ]);
        } catch (\Exception $e) {
            return redirect()->to('investmentlist')->with('error', 'API request failed: ' . $e->getMessage());
        }
    }
    // public function get_investment_details($id)
    // {
    //     $investment = $this->model->db->table('tbl_investment')
    //         ->where('investment_id', $id)
    //         ->where('status', 0)
    //         ->get()
    //         ->getRowArray();

    //     if (!$investment) {
    //         return $this->response->setJSON(['success' => false, 'message' => 'Investment not found']);
    //     }

    //     return $this->response->setJSON([
    //         'success' => true,
    //         'data' => [
    //             'amount' => $investment['amount'],
    //             'currency' => $investment['currency']
    //         ]
    //     ]);
    // }
    //     public function investment_update($id)
    // {
    //     // 1. Get posted investment data
    //     $investmentData = [
    //         'investment_date'    => $this->request->getPost('investment_date'),
    //         'investor_id'        => $this->request->getPost('investor_id'),
    //         'client_id'        => $this->request->getPost('investee_id'),
    //         'project_id'         => $this->request->getPost('project_id'),
    //         'amount'             => $this->request->getPost('amount'),
    //         'conversion_rate'    => $this->request->getPost('conversion_rate'),
    //         'total_amount'       => $this->request->getPost('total_amount'),
    //         'currency'           => $this->request->getPost('currency'),
    //         'maturity_date'      => $this->request->getPost('matured_date'),
    //         'payment_status'     => $this->request->getPost('payment_status'),
    //         'paid_amount'        => $this->request->getPost('paid_amount'),
    //         'balance_amount'     => $this->request->getPost('balance_amount'),
    //         'next_payment_date'  => $this->request->getPost('next_payment_date'),
    //     ];

    //     // 2. Update main investment record
    //     $updated = $this->model->updateRecord('tbl_investment', $investmentData, ['id' => $id]);

    //     // 3. Handle agreement_doc
    //     $agreementDoc = $this->request->getFile('agreement_doc');
    //     if ($agreementDoc && $agreementDoc->isValid() && !$agreementDoc->hasMoved()) {
    //         $fileName = $agreementDoc->getRandomName();
    //         $agreementDoc->move(FCPATH . 'uploads/documents', $fileName);

    //         $docData = [
    //             'investment_id' => $id,
    //             'document'      => $fileName,
    //             'doc_type'      => 'agreement',
    //             'status'        => 0
    //         ];

    //         // Check for existing agreement doc
    //         $existing = $this->model->get_specific_columns(
    //             'tbl_documents',
    //             ['document'],
    //             ['investment_id' => $id, 'doc_type' => 'agreement']
    //         );

    //         if (!empty($existing)) {
    //             // Update existing agreement doc
    //             $this->model->updateRecord('tbl_documents', $docData, [
    //                 'investment_id' => $id,
    //                 'doc_type'      => 'agreement'
    //             ]);
    //         } else {
    //             // Insert new agreement doc
    //             $this->model->insert_to_tb('tbl_documents', $docData);
    //         }
    //     }

    //     // 4. Handle multiple additional_docs upload
    //     $additionalDocs = $this->request->getFiles()['additional_docs'] ?? [];
    //     foreach ($additionalDocs as $file) {
    //         if ($file->isValid() && !$file->hasMoved()) {
    //             $fileName = $file->getRandomName();
    //             $file->move(FCPATH . 'uploads/documents', $fileName);

    //             $docData = [
    //                 'investment_id' => $id,
    //                 'document'      => $fileName,
    //                 'doc_type'      => 'additional',
    //                 'status'        => 0
    //             ];

    //             $this->model->insert_to_tb('tbl_documents', $docData);
    //         }
    //     }

    //     // 5. Final redirect with message
    //     if ($updated) {
    //         return redirect()->to('investmentlist')->with('success', 'Investment updated successfully.');
    //     } else {
    //         return redirect()->back()->with('error', 'Failed to update investment.');
    //     }
    // }

    // public function investment_update($id) {
    //     try {
    //         $apiUrl = base_url('api/investment-update/' . $id);
    //         log_message('debug', 'API URL: ' . $apiUrl);
    //         // Debug the URL

    //         $response = $this->apiCall->post($apiUrl, [
    //             'form_params' => $this->request->getPost()
    //         ]);

    //         $result = json_decode($response->getBody(), true);

    //     } catch (\Exception $e) {
    //         log_message('error', 'API call failed: ' . $e->getMessage());
    //         return redirect()->back()->withInput()->with('error', 'Connection error: Unable to update investment. Please check your internet connection and try again.');
    //     }

    //     // Check for 'success' key
    //     if (!empty($result['success']) && $result['success'] === true) {
    //         return redirect()->to('investmentlist')->with('success', $result['message']);
    //     } else {
    //         $errorMessage = $result['message'] ?? 'Update failed: Please verify all required fields are filled correctly and try again.';
    //         return redirect()->back()->withInput()->with('error', $errorMessage);
    //     }
    // }

    public function investment_update($id)
    {
        try {
            $apiUrl = base_url('api/investment-update/' . $id);
            log_message('debug', 'API URL: ' . $apiUrl);
            // Debug the URL

            $response = $this->apiCall->post($apiUrl, [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            log_message('error', 'API call failed: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Connection error: Unable to update investment. Please check your internet connection and try again.');
        }

        // Check if API response is valid
        if (empty($result)) {
            log_message('error', 'Empty API response received');
            return redirect()->back()->withInput()->with('error', 'Invalid response from server. Please try again.');
        }

        // Check for 'status' key instead of 'success'
        if (!empty($result['status']) && $result['status'] === true) {
            $successMessage = $result['message'] ?? 'Investment updated successfully!';
            return redirect()->to('investmentlist')->with('success', $successMessage);
        } else {
            $errorMessage = $result['message'] ?? 'Update failed: Please verify all required fields are filled correctly and try again.';
            log_message('error', 'Investment update failed: ' . $errorMessage);
            return redirect()->back()->withInput()->with('error', $errorMessage);
        }
    }

    public function add_payment()
    {
        // Decode raw JSON input
        $json = $this->request->getBody();
        $data = json_decode($json, true);

        $investmentId      = $data['investment_id'] ?? null;
        $previousBalance   = (float) ($data['previousBalance'] ?? 0);
        $paidAmount        = (float) ($data['paidAmount'] ?? 0);
        $currentBalance    = (float) ($data['currentBalance'] ?? 0);
        $nextPaymentDate   = $data['nextPaymentDate'] ?? null;

        if (!$investmentId || $paidAmount < 0 || $currentBalance < 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid input values.'
            ]);
        }
        // ✅ 2. Fetch current paid amount from DB
        $current = $this->model->get_specific_columns('tbl_investment', ['paid_amount'], ['id' => $investmentId]);
        $existingPaid = (float) ($current[0]['paid_amount'] ?? 0);

        // ✅ 3. Add new amount to existing paid
        $updatedPaidAmount = $existingPaid + $paidAmount;

        // Update data
        $updateData = [
            'paid_amount'       => $updatedPaidAmount,
            'balance_amount'    => $currentBalance,
            'next_payment_date' => $nextPaymentDate
        ];

        $updated = $this->model->updateRecord('tbl_investment', $updateData, ['id' => $investmentId]);

        return $this->response->setJSON([
            'status' => $updated ? 'success' : 'error',
            'message' => $updated ? 'Payment updated successfully.' : 'Failed to update payment.'
        ]);
    }


    // public function dashboard()
    // {
    //     $today = date('Y-m-d');
    //     $range = $this->request->getPost('range') ?? $this->request->getGet('range') ?? 'yearly';

    //     // Initialize chart variables
    //     $table = 'tbl_investment';
    //     $columns = [];
    //     $groupBy = '';
    //     $conditions = ['status' => 0, 'maturity_date >=' => $today];
    //     $fixedLabels = [];
    //     $labelMap = [];

    //     // Setup chart parameters by range
    //     if ($range === 'yearly') {
    //         $lastYear = date('Y') - 1;
    //         $conditions = ['YEAR(investment_date)' => $lastYear];
    //         $columns = ['MONTH(investment_date) as label', 'SUM(total_amount) as total'];
    //         $groupBy = 'MONTH(investment_date)';
    //         $fixedLabels = range(1, 12);
    //         $labelMap = array_combine(range(1, 12), ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']);
    //     } elseif ($range === 'monthly') {
    //         $year = date('Y');
    //         $month = date('m');
    //         $conditions = ['YEAR(investment_date)' => $year, 'MONTH(investment_date)' => $month];
    //         $columns = [
    //             "CASE
    //                 WHEN DAY(investment_date) BETWEEN 1 AND 6 THEN '1-6'
    //                 WHEN DAY(investment_date) BETWEEN 7 AND 12 THEN '7-12'
    //                 WHEN DAY(investment_date) BETWEEN 13 AND 18 THEN '13-18'
    //                 WHEN DAY(investment_date) BETWEEN 19 AND 24 THEN '19-24'
    //                 ELSE '25-end'
    //             END as label",
    //             'SUM(total_amount) as total'
    //         ];
    //         $groupBy = 'label';
    //         $fixedLabels = ['1-6', '7-12', '13-18', '19-24', '25-end'];
    //     } elseif ($range === 'weekly') {
    //         $startOfWeek = date('Y-m-d', strtotime('sunday last week'));
    //         $endOfWeek = date('Y-m-d', strtotime('saturday this week'));
    //         $conditions = "investment_date BETWEEN '$startOfWeek' AND '$endOfWeek'";
    //         $columns = ['DATE_FORMAT(investment_date, "%W") as label', 'SUM(total_amount) as total'];
    //         $groupBy = 'DAYOFWEEK(investment_date)';
    //         $fixedLabels = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    //     }

    //     // Fetch chart data
    //     $data = $this->model->getJoinedData(
    //         $table,
    //         [],
    //         $columns,
    //         $conditions,
    //         'array',
    //         $groupBy
    //     );

    //     // Prepare chart response
    //     $results = array_column($data, 'total', 'label');
    //     $labels = [];
    //     $values = [];

    //     foreach ($fixedLabels as $label) {
    //         $labels[] = $range === 'yearly' ? ($labelMap[$label] ?? $label) : $label;
    //         $values[] = isset($results[$label]) ? (float)$results[$label] : 0;
    //     }

    //     // AJAX request returns only chart data
    //     if ($this->request->isAJAX()) {
    //         return $this->response->setJSON([
    //             'labels' => $labels,
    //             'data' => $values
    //         ]);
    //     }

    //     // Dashboard KPIs
    //     $today = date('Y-m-d');
    //     $next30Days = date('Y-m-d', strtotime('+30 days'));

    //     $totalInvestments = $this->model->get_specific_columns(
    //         'tbl_investment',
    //         'COUNT(*) as total',
    //         ['status' => 0, 'maturity_date >=' => $today]
    //     )[0]['total'] ?? 0;

    //     $totalAmount = $this->model->get_specific_columns(
    //         'tbl_investment',
    //         'SUM(total_amount) as total',
    //         ['status' => 0, 'maturity_date >' => $today]
    //     )[0]['total'] ?? 0;

    //     $incomeEntries = $this->model->get_specific_columns(
    //         'tbl_account',
    //         'id, name',
    //         ['type' => 2, 'status' => 0],
    //         '',
    //         ['id' => 'DESC']
    //     );

    //     foreach ($incomeEntries as &$income) {
    //         $accountId = $income['id'];

    //         $total = $this->model->get_specific_columns(
    //             'tbl_transactions_sub',
    //             'SUM(credit - debit) as amount',
    //             ['acc_id' => $accountId]
    //         );

    //         $income['amount'] = $total[0]['amount'] ?? 0;
    //     }
    //     $expenseEntries = $this->model->get_specific_columns(
    //         'tbl_account',
    //         'id, name',
    //         ['type' => 3, 'status' => 0]
    //     );

    //     foreach ($expenseEntries as &$expense) {
    //         $accountId = $expense['id'];

    //         $total = $this->model->get_specific_columns(
    //             'tbl_transactions_sub',
    //             'SUM(debit - credit) as amount',
    //             ['acc_id' => $accountId]
    //         );

    //         $expense['amount'] = $total[0]['amount'] ?? 0;
    //     }


    //     $active_investments = $this->model->get_specific_columns(
    //         'tbl_investment',
    //         'COUNT(*) as total',
    //         ['status' => 0, 'maturity_date >' => $today]
    //     )[0]['total'] ?? 0;

    //     $activeInvestorsWithMaturedCount = $this->model->get_specific_columns(
    //         'tbl_investment',
    //         'COUNT(DISTINCT investor_id) as total',
    //         ['status' => 0, 'maturity_date >' => $today]
    //     )[0]['total'] ?? 0;

    //     $maturingNext30Count = $this->model->get_specific_columns(
    //         'tbl_investment',
    //         'COUNT(*) as total',
    //         [
    //             'status' => 0,
    //             'maturity_date >=' => $today,
    //             'maturity_date <=' => $next30Days
    //         ]
    //     )[0]['total'] ?? 0;

    //     $overdue_payments = $this->model->get_specific_columns(
    //         'tbl_investment',
    //         'COUNT(*) as total',
    //         ['status' => 0, 'maturity_date <' => $today]
    //     )[0]['total'] ?? 0;

    //     $investment_distribution = $this->model->getJoinedData(
    //         'tbl_investment i',
    //         ['tbl_client_projects ip' => 'ip.id = i.project_id'],
    //         ['ip.project_name', 'SUM(i.total_amount) as total_investment'],
    //         ['i.status' => 0],
    //         'array',
    //         'ip.project_name'
    //     );
    //     $distribution_labels = array_column($investment_distribution, 'project_name');
    //     $distribution_data = array_column($investment_distribution, 'total_investment');

    //     // Get all investments ordered by oldest date first
    //     $all_investments = $this->model->getJoinedData(
    //         'tbl_investment i',
    //         ['tbl_ethicb_profile inv' => 'inv.id = i.investor_id','tbl_client_projects p'   => 'p.id = i.project_id'],
    //         'i.*, inv.customer_name,p.project_name',
    //         [],
    //         'array',
    //         '',
    //         ['i.investment_date' => 'ASC']
    //     );

    //     $recent_investments = array_filter($all_investments, function ($investment) {
    //         return isset($investment['balance_amount']) && $investment['balance_amount'] > 0;
    //     });

    //     $recent_investments = array_slice($recent_investments, 0, 5);



    //     $upcoming_payouts = $this->model->getJoinedData(
    //         'tbl_roi_collections rc',
    //         [],
    //         'rc.id, rc.roi_record_id, rc.investment_id, rc.roi_date, rc.roi_received_date, rc.investee_project_id, rc.investor_id, rc.investee_id, rc.payout_method, rc.reference_no',
    //         [],
    //         'array',
    //         '',
    //         ['rc.id' => 'ASC']
    //     );

    //     log_message('debug', 'ROI Collections data: ' . json_encode($upcoming_payouts));

    //     // Load dashboard view
    //     return view('investment/dashboard', [
    //         'totalInvestments' => $totalInvestments,
    //         'totalAmount' => $totalAmount,
    //         'active_investments' => $active_investments,
    //         'overdue_payments' => $overdue_payments,
    //         'recent_investments' => $recent_investments,
    //         'upcoming_payouts' => $upcoming_payouts,
    //         'maturingNext30Count' => $maturingNext30Count,
    //         'distribution_labels' => $distribution_labels,
    //         'distribution_data' => $distribution_data,
    //         'activeInvestorsWithMaturedCount' => $activeInvestorsWithMaturedCount,
    //         'incomeEntries' => $incomeEntries,
    //         'expenseEntries' => $expenseEntries
    //     ]);
    // }
    public function dashboard()
    {
        // Call API to get dashboard data
        $response = $this->apiCall->get(base_url('api/dashboard_data'));

        // Decode API response
        $apiResult = json_decode($response->getBody(), true);
        // Define default result
        $result = [
            'totalInvestments' => 0,
            'totalAmount' => 0,
            'active_investments' => 0,
            'overdue_payments' => 0,
            'recent_investments' => [],
            'upcoming_payouts' => [],
            'maturingNext30Count' => 0,
            'distribution_labels' => [],
            'distribution_data' => [],
            'activeInvestorsWithMaturedCount' => 0,
            'incomeEntries' => [],
            'expenseEntries' => [],
        ];

        // If API response is valid, override defaults with actual values
        if ($apiResult && is_array($apiResult)) {
            $result['totalInvestments']               = $apiResult['totalInvestments'];
            $result['totalAmount']                    = $apiResult['totalAmount'];
            $result['active_investments']             = $apiResult['active_investments'];
            $result['overdue_payments']               = $apiResult['overdue_payments'];
            $result['recent_investments']             = $apiResult['recent_investments'];
            $result['upcoming_payouts']               = $apiResult['upcoming_payouts'];
            $result['maturingNext30Count']            = $apiResult['maturingNext30Count'];
            $result['distribution_labels']            = $apiResult['distribution_labels'];
            $result['distribution_data']              = $apiResult['distribution_data'];
            $result['activeInvestorsWithMaturedCount'] = $apiResult['activeInvestorsWithMaturedCount'];
            $result['incomeEntries']                  = $apiResult['incomeEntries'];
            $result['expenseEntries']                 = $apiResult['expenseEntries'];
        }

        // Pass data to dashboard view
        return view('investment/dashboard', $result);
    }

    //sreedevi

    // public function create_ROI_form()
    // {
    //     $invest_id = $this->request->getGet('id') ?? null;

    //     if (!$invest_id) {
    //         session()->setFlashdata('error', 'No investment ID was provided.');
    //         return redirect('investmentlist');
    //     }

    //     $tableName = 'tbl_investment invmts';
    //     $joins = [
    //         'tbl_ethicb_profile AS investor' => 'investor.id = invmts.investor_id AND investor.customer_type = 0',
    //         'tbl_ethicb_profile AS client'   => 'client.id = invmts.client_id AND client.customer_type = 1',
    //         'tbl_client_projects AS pjct'    => 'pjct.id = invmts.project_id',
    //     ];

    //     $columns = [
    //         'invmts.id AS invest_id',
    //         'invmts.reference_no',
    //         'invmts.maturity_date',
    //         'invmts.investment_date AS inv_date',
    //         'invmts.amount',

    //         // Project
    //         'pjct.project_name',
    //         'pjct.payout_method',
    //         'pjct.roi_type',
    //         'pjct.roi_date',
    //         'pjct.roi_frequency',
    //         'pjct.id AS project_id',
    //         'pjct.investee_roi_value',
    //         'pjct.agency_roi_value',

    //         // Investor (EthicB profile)
    //         'investor.id AS investor_id',
    //         'investor.customer_name AS investor_name',
    //         'investor.office_number AS investor_contact',

    //         // Client (EthicB profile)
    //         'client.id AS investee_id',
    //         'client.customer_name AS investee_name',
    //         'client.office_number AS investee_contact',
    //     ];

    //     $condition = ['invmts.id' => $invest_id, 'invmts.status' => 0];

    //     $data = $this->model->getJoinedData(
    //         $tableName,
    //         $joins,
    //         $columns,
    //         $condition,
    //         'array'
    //     );

    //     if (!empty($data)) {
    //         return view('investment/addROIcollection', [
    //             'investmentData' => $data,
    //         ]);
    //     } else {
    //         session()->setFlashdata('error', 'No Data For This ID.');
    //         return redirect('investmentlist');
    //     }
    // }
    public function create_ROI_form()
    {
        $invest_id = $this->request->getGet('id');

        if (empty($invest_id)) {
            session()->setFlashdata('error', 'Invalid request. Investment ID is missing.');
            return redirect('investmentlist');
        }

        // Call API with query param properly
        $response = $this->apiCall->get(base_url('api/roi_form_data'), [
            'query' => [
                'id' => $invest_id
            ]
        ]);

        // Decode API response
        $result = json_decode($response->getBody(), true);

        // Handle API response
        if (!$result || $result['status'] === false) {
            session()->setFlashdata('error', $result['message'] ?? 'Error fetching ROI data.');
            return redirect('investmentlist');
        }

        // Pass data to view
        return view('investment/addROIcollection', [
            'investmentData' => $result['data'],
        ]);
    }


    // public function projectlist()
    // {
    //     $currentPage = $this->request->getVar('page-nr') ?? 1;
    //     $rows_per_page = 10;
    //     $start = ($currentPage - 1) * $rows_per_page;
    //     $search = $this->request->getVar('search') ?? '';

    //     // Base condition
    //     $conditions = ['tbl_client_projects.status' => 0];

    //     // Table and joins
    //     $mainTable = 'tbl_client_projects';
    //     $joins = [
    //         'tbl_ethicb_profile' => 'tbl_ethicb_profile.id = tbl_client_projects.customer_id',
    //         'tbl_investment' => 'tbl_investment.project_id = tbl_client_projects.id',
    //     ];

    //     // Count total items
    //     $projectsCount = $this->model->get_specific_columns(
    //         'tbl_client_projects',
    //         ['COUNT(DISTINCT tbl_client_projects.id) AS total_count'],
    //         $conditions
    //     );
    //     $totalItems = (int) ($projectsCount[0]['total_count'] ?? 0);
    //     $totalPages = ceil($totalItems / $rows_per_page);
    //     $columns = 'tbl_client_projects.*,
    //                 tbl_ethicb_profile.customer_name,
    //                 tbl_ethicb_profile.building_no,
    //                 tbl_ethicb_profile.street_name,
    //                 tbl_ethicb_profile.city,
    //                 COUNT(tbl_investment.investor_id) AS investorCount';
    //     $groupBy = ['tbl_client_projects.id'];
    //     $orderBy = ['tbl_client_projects.id' => 'DESC'];
    //     $projects = $this->model->getJoinedDataPagination(
    //         $mainTable,
    //         $joins,
    //         $columns,
    //         $conditions,
    //         'array',
    //         $groupBy,
    //         $orderBy,
    //         $rows_per_page,
    //         $start
    //     );

    //     return view('investment/listprojects', [
    //         'projects' => $projects,
    //         'totalPages' => $totalPages,
    //         'page' => $currentPage,
    //         'itemsPerPage' => $rows_per_page,
    //         'search' => $search,
    //     ]);
    // }
    public function projectlist()
    {
        $currentPage = $this->request->getGet('page') ?? 1;
        $search = $this->request->getGet('search') ?? '';

        // Build API URL with query parameters
        $apiUrl = base_url("api/getProjectList?page={$currentPage}&search=" . urlencode($search));

        // Make the API call
        $response = $this->apiCall->get($apiUrl);
        $result = json_decode($response->getBody(), true);

        // Handle possible API failure
        if (!$result || $result['status'] !== 'success') {
            return view('investment/listprojects', [
                'projects' => [],
                'totalPages' => 0,
                'page' => $currentPage,
                'itemsPerPage' => 10,
                'search' => $search,
                'error' => 'Unable to fetch project data from API.'
            ]);
        }

        // Pass the API data to the view
        return view('investment/listprojects', [
            'projects' => $result['projects'],
            'totalPages' => $result['pagination']['totalPages'],
            'page' => $result['pagination']['currentPage'],
            'itemsPerPage' => $result['pagination']['itemsPerPage'],
            'search' => $search
        ]);
    }
    //    public function projectview()
    //     {
    //         $id = $this->request->getGet('id');
    //         $mainTable = 'tbl_client_projects cp';

    //         $joins = [
    //             'tbl_ethicb_profile AS ep'       => 'ep.id = cp.customer_id', // Client info
    //             'tbl_investment'                 => 'tbl_investment.project_id = cp.id', // Optional investments
    //             'tbl_ethicb_profile AS investor' => 'investor.id = tbl_investment.investor_id', // Optional investor
    //         ];

    //         $columns = [
    //             'cp.*',
    //             'ep.customer_name AS client_name',
    //             'ep.office_number AS client_number',
    //             'ep.email AS client_email',
    //             'ep.building_no AS client_building_no',
    //             'ep.street_name AS client_street',
    //             'ep.city AS client_city',
    //             'ep.district AS client_district',
    //             'ep.country AS client_country',
    //             'ep.pincode AS client_pincode',
    //             // 'ep.start_date',
    //             // 'ep.maturity_date',
    //             // 'ep.roi_date',
    //             // 'ep.roi_type',
    //             // 'ep.investment_term',
    //             // 'ep.investee_roi_value',
    //             // 'ep.roi_frequency',
    //             // 'ep.agency_roi_value',
    //             // 'ep.investment_term',

    //             // Investment
    //             'tbl_investment.investment_date',
    //             'tbl_investment.amount',
    //             'tbl_investment.maturity_date AS investment_maturity_date',
    //             'tbl_investment.investor_id',

    //             // Investor
    //             'investor.customer_name AS investor_name',
    //             'investor.email AS investor_email',
    //             'investor.office_number AS investor_office',
    //             'investor.building_no AS investor_building_no',
    //             'investor.street_name AS investor_street',
    //             'investor.district AS investor_district',
    //             'investor.city AS investor_city',
    //             'investor.country AS investor_country',
    //             'investor.pincode AS investor_pincode',
    //             'investor.priority_level',
    //             'investor.id AS investor_id',
    //             'investor.customer_subtype AS investor_type',
    //         ];

    //         $conditions = [
    //             'cp.id'     => $id,
    //             'cp.status' => 0,
    //         ];

    //         $result = $this->model->getJoinedData($mainTable, $joins, $columns, $conditions);
    //         $projects = $result[0];
    //         $investors = [];
    //         $investments = [];
    //         $seenInvestors = [];
    //         $seenInvestments = [];

    //         foreach ($result as $row) {
    //             // Add investment only if exists
    //             if (!empty($row['investment_date'])) {
    //                 $investmentKey = $row['investment_date'] . '|' . $row['investor_name'] . '|' . $row['project_name'] . '|' . $row['amount'];
    //                 if (!isset($seenInvestments[$investmentKey])) {
    //                     $investments[] = [
    //                         'investment_date' => $row['investment_date'],
    //                         'investor_name'   => $row['investor_name'],
    //                         'project_name'    => $row['project_name'],
    //                         'amount'          => $row['amount'],
    //                         'maturity_date'   => $row['investment_maturity_date'],
    //                     ];
    //                     $seenInvestments[$investmentKey] = true;
    //                 }
    //             }

    //             // Add investor only if exists
    //             if (!empty($row['investor_id'])) {
    //                 $investorKey = $row['investor_name'] . '|' . $row['investor_email'];
    //                 if (!isset($seenInvestors[$investorKey])) {
    //                     $investors[] = [
    //                         'investor_name'        => $row['investor_name'],
    //                         'investor_email'       => $row['investor_email'],
    //                         'investor_office'      => $row['investor_office'],
    //                         'investor_id'          => $row['investor_id'],
    //                         'investor_building_no' => $row['investor_building_no'],
    //                         'investor_street'      => $row['investor_street'],
    //                         'investor_district'    => $row['investor_district'],
    //                         'investor_city'        => $row['investor_city'],
    //                         'investor_country'     => $row['investor_country'],
    //                         'investor_pincode'     => $row['investor_pincode'],
    //                         'priority_level'       => $row['priority_level'],
    //                         'investor_type'        => $row['investor_type'],
    //                     ];
    //                     $seenInvestors[$investorKey] = true;
    //                 }
    //             }
    //         }

    //         return view('investment/viewproject', [
    //             'projects'    => $projects,
    //             'investments' => $investments,
    //             'investors'   => $investors,
    //         ]);
    //     }
    //     public function projectedit($id)
    //     {
    //         if ($id !== null) {
    //             // Get specific investee
    //             // Get projects only for that investee
    //             $projectData = $this->model->get_specific_columns(
    //                 'tbl_client_projects',
    //                 ['*'],
    //                 ['id' => $id, 'status' => 0]
    //             );

    //             if (!empty($projectData)) {
    //                 $projects = $projectData[0];
    //                 $cust_id = $projectData[0]['customer_id'];
    //                 $investee = $this->model->get_specific_columns(
    //                     'tbl_ethicb_profile',
    //                     ['id', 'customer_name'],
    //                     ['id' => $cust_id, 'status' => 0]
    //                 );
    //                 $docs = $this->model->get_specific_columns(
    //                     'tbl_documents',
    //                     ['id', 'doc_type', 'document'],
    //                     ['customer_id' => $cust_id, 'status' => 0]
    //                 );
    //             } else {
    //                 $cust_id = ['id' => null, 'customer_name' => 'No Project'];
    //                 $investee = [];
    //             }

    //             return view('investment/edit_project', [
    //                 'investee' => $investee,
    //                 'projects' => $projects,
    //                 'docs' => $docs,
    //                 'showDropdown' => false
    //             ]);
    //         }


    //         $mainTable = 'tbl_client_projects';
    //         $joins = [
    //             'tbl_ethicb_profile'      => 'tbl_ethicb_profile.id = tbl_client_projects.customer_id',
    //             'tbl_investment'      => 'tbl_investment.project_id = tbl_client_projects.id',
    //         ];
    //         $columns = 'tbl_client_projects.*,
    //         tbl_ethicb_profile.id,
    //         tbl_ethicb_profile.customer_name,
    //         tbl_ethicb_profile.building_no,
    //         tbl_ethicb_profile.street_name,
    //         tbl_ethicb_profile.city,
    //         COUNT(DISTINCT CASE WHEN customer_type = 0 THEN tbl_investment.customer_id END) AS investorCount';

    //         $conditions = ['tbl_client_projects.id' => $id, 'tbl_client_projects.status' => 0];

    //         // Fetch paginated data
    //         $projects = $this->model->getJoinedData(
    //             $mainTable,
    //             $joins,
    //             $columns,
    //             $conditions,          // no conditions
    //         );

    //         // Get data using the model
    //         // $result = $this->model->getJoinedData('tbl_client_projects', $joins, $columns, $conditions);

    //         if (empty($projects)) {
    //             // Handle case where no investee is found
    //             return redirect()->back()->with('error', 'Project not found.');
    //         }

    //         // Extract investee details from the first row
    //         $firstRow = $projects[0];
    //         $projectDetails = [
    //             'investorCount' => $firstRow['investorCount'],
    //             // 'description' => $firstRow['project_description'],
    //             'project_name' => $firstRow['project_name'],
    //             'id' => $firstRow['id'],
    //             'customer_name' => $firstRow['customer_name'],
    //             'building_no' => $firstRow['building_no'],
    //             'street_name' => $firstRow['street_name'],
    //             'city' => $firstRow['city'],
    //         ];

    //         return view('investment/edit_project', [
    //             'project' => $projectDetails,
    //         ]);
    //     }
    // public function delete_project($id)
    // {
    //     $conditions = ['id' => $id];
    //     $data = ['status' => 1];

    //     $result = $this->model->updateRecord('tbl_client_projects', $data, $conditions);

    //     if ($result) {
    //         return $this->response->setJSON(['success' => true]);
    //     } else {
    //         return $this->response->setJSON(['success' => false]);
    //     }
    // }
    // public function save_ROI_form()
    // {
    //     // Define the table name where the data will be saved
    //     $tableName = 'tbl_roi_collections';

    //     // Collect the data from the form submission
    //     $data = [
    //         'added_by'                => session()->get('user_id') ?? 1,  // Default to 1 if not available
    //         'ip_address'              => $this->request->getIPAddress(),
    //         'roi_record_id'           => $this->request->getPost('roi_record_id'),  // Read-only field
    //         'reference_no'              => $this->request->getPost('reference_no'),
    //         'investment_id'            => $this->request->getPost('invest_id'), // Investment ID
    //         'investor_id'             => $this->request->getPost('investor_id'),  // Investor ID
    //         'investee_id'             => $this->request->getPost('investee_id'),  // Investee ID
    //         'investee_project_id'     => $this->request->getPost('project_id'),  // Project ID
    //         'payout_method'           => $this->request->getPost('payout_method'),  // Payout method from the form
    //         'roi_received_date'       => $this->request->getPost('roi_received_date'),  // Paid date from the form
    //         'roi_date'                => $this->request->getPost('inv_date'),  // ROI date calculated based on frequency

    //     ];

    //     // Insert data into the database
    //     $saved_id = $this->model->insert_to_tb($tableName, $data);

    //     // Check if the insertion was successful and redirect accordingly
    //     if ($saved_id) {
    //         return redirect('list_ROICollections');
    //     } else {
    //         return redirect()->back()->with('error', 'Failed to save ROI data.');
    //     }
    // }
    public function save_ROI_form()
    {
        try {

            $response = $this->apiCall->post(base_url('api/saveroi'), [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'API call failed: ' . $e->getMessage());
        }

        if (!empty($result['status']) && $result['status'] === true) {
            return redirect()->to('investmentlist')->with('success', $result['message']);
        } else {
            return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Add ROI record failed');
        }
    }

    //     // public function list_ROI_Collections()
    //     // {
    //     //     // Get filter inputs from GET
    //     //     $search = $this->request->getGet('search');
    //     //     $client_filter = $this->request->getGet('client');
    //     //     $investor_filter = $this->request->getGet('investor');
    //     //     $country_filter = $this->request->getGet('country');
    //     //     $roi_date = $this->request->getGet('roi_date');
    //     //     // $to_date = $this->request->getGet('to_date'); // if needed later

    //     //     $table_Name = 'tbl_roi_collections roic';
    //     //     $condition1 = [
    //     //         'status' => 0
    //     //     ];

    //     //     // Get total count for pagination - Apply filters here too if needed
    //     //     // For better pagination, you might want to apply filters on count as well (optional)
    //     //     $result['roicount'] = $this->model->get_specific_columns($table_Name, ['COUNT(roic.id) AS total_count'], $condition1);
    //     //     $totalItems = ($result['roicount'][0]['total_count'] ?? 0);

    //     //     // Pagination variables
    //     //     $rows_per_page = 10;
    //     //     $totalPages = ($totalItems > 0) ? (int) ceil($totalItems / $rows_per_page) : 1;
    //     //     $currentPage = ($this->request->getGet('page-nr') ?? 1);

    //     //     // Ensure currentPage doesn't exceed totalPages
    //     //     if ($currentPage > $totalPages) {
    //     //         $currentPage = $totalPages;
    //     //     }

    //     //     $start = ($currentPage - 1) * $rows_per_page;
    //     //     $tableName = 'tbl_roi_collections roic';

    //     //     // Join tables
    //     //     $joins = [
    //     //         'tbl_investment inv' => 'roic.investment_id = inv.id',
    //     //         'tbl_ethicb_profile AS investor' => 'investor.id = roic.investor_id AND investor.customer_type = 0',
    //     //         'tbl_ethicb_profile AS client'   => 'client.id = roic.investee_id AND client.customer_type = 1'
    //     //     ];

    //     //     // Select columns
    //     //     $columns = [
    //     //         'inv.investment_date AS inv_date',
    //     //         'roic.roi_record_id',
    //     //         'roic.id AS roi_id',
    //     //         'roic.investment_id',
    //     //         'roic.roi_received_date',
    //     //         'roic.reference_no',
    //     //         'investor.customer_name AS investor_name',
    //     //         'investor.office_number AS investor_contact',
    //     //         'client.customer_name AS client_name',
    //     //         'client.office_number AS client_contact'
    //     //     ];

    //     //     // Build conditions array with filters
    //     //     $conditions = ['roic.status' => 0];


    //     //     // Search filter - match investor or client name or ROI record ID
    //     //     if (!empty($search)) {
    //     //         $escapedSearch = $this->db->escapeLikeString($search);
    //     //         // Append a raw OR condition inside a grouped key
    //     //         $conditions["(investor.customer_name LIKE '%{$escapedSearch}%'
    //     //     OR client.customer_name LIKE '%{$escapedSearch}%'
    //     //     OR roic.roi_record_id LIKE '%{$escapedSearch}%')"] = null;
    //     //     }

    //     //     // Filter by client ID
    //     //     if (!empty($client_filter)) {
    //     //         $conditions['client.id'] = $client_filter;
    //     //     }

    //     //     // Filter by investor ID
    //     //     if (!empty($investor_filter)) {
    //     //         $conditions['investor.id'] = $investor_filter;
    //     //     }

    //     //     // Filter by country ID (assuming country linked to client)
    //     //     if (!empty($country_filter)) {
    //     //         $conditions['client.country_id'] = $country_filter;
    //     //     }

    //     //     // Filter by from_date on roi_received_date
    //     //     // if (!empty($from_date)) {
    //     //     //     $conditions['roic.roi_received_date >='] = $from_date;
    //     //     // }

    //     //     // Uncomment below if you want to add to_date filter later

    //     //     if (!empty($roi_date)) {
    //     //         $conditions['roic.roi_received_date <='] = $roi_date;
    //     //     }


    //     //     // Fetch filter dropdown data
    //     //     $countries = $this->model->get_specific_columns(
    //     //         'tbl_countries',
    //     //         'id, name',
    //     //         ['status' => 0]
    //     //     );
    //     //     $investors = $this->model->get_specific_columns(
    //     //         'tbl_ethicb_profile',
    //     //         'id, customer_name',
    //     //         ['status' => 0, 'customer_type' => 0]
    //     //     );
    //     //     $clients = $this->model->get_specific_columns(
    //     //         'tbl_ethicb_profile',
    //     //         'id, customer_name',
    //     //         ['status' => 0, 'customer_type' => 1]
    //     //     );

    //     //     // Get paginated data with filters
    //     //     $roiCollections = $this->model->getJoinedDataPagination(
    //     //         $tableName,
    //     //         $joins,
    //     //         $columns,
    //     //         $conditions,
    //     //         'array',
    //     //         '',
    //     //         [],
    //     //         $rows_per_page,
    //     //         $start
    //     //     );

    //     //     // Return data and filters to view
    //     //     return view('investment/ROIlist', [
    //     //         'roiCollections' => $roiCollections,
    //     //         'totalPages'     => $totalPages,
    //     //         'page'           => $currentPage,
    //     //         'itemsPerPage'   => $rows_per_page,
    //     //         'search'         => $search,
    //     //         'countries'      => $countries,
    //     //         'investors'      => $investors,
    //     //         'clients'        => $clients,
    //     //         'client_filter'  => $client_filter,
    //     //         'investor_filter' => $investor_filter,
    //     //         'country_filter' => $country_filter,
    //     //         'from_date'      => $roi_date,
    //     //         // 'to_date'      => $to_date,
    //     //     ]);
    //     // }

    public function list_ROI_Collections()
    {
        // Collect filter parameters from GET
        $search = $this->request->getGet('search');
        $client_filter = $this->request->getGet('client');
        $investor_filter = $this->request->getGet('investor');
        $country_filter = $this->request->getGet('country');
        $roi_date = $this->request->getGet('roi_date');
        $pageNr = $this->request->getGet('page-nr') ?? 1;

        // Call the API
        $response = $this->apiCall->get(base_url('api/getROICollectionList'), [
            'query' => [
                'search' => $search,
                'client' => $client_filter,
                'investor' => $investor_filter,
                'country' => $country_filter,
                'roi_date' => $roi_date,
                'page-nr' => $pageNr,
            ]
        ]);

        $result = json_decode($response->getBody(), true);

        // Fetch filter dropdown data
        $countries = $this->model->get_specific_columns(
            'tbl_countries',
            'id, name',
            ['status' => 0]
        );
        $investors = $this->model->get_specific_columns(
            'tbl_ethicb_profile',
            'id, customer_name',
            ['status' => 0, 'customer_type' => 0]
        );
        $clients = $this->model->get_specific_columns(
            'tbl_ethicb_profile',
            'id, customer_name',
            ['status' => 0, 'customer_type' => 1]
        );

        // Return view
        return view('investment/ROIlist', [
            'roiCollections' => $result['data'] ?? [],
            'totalPages'     => $result['pagination']['totalPages'] ?? 1,
            'page'           => $result['pagination']['currentPage'] ?? 1,
            'itemsPerPage'   => $result['pagination']['itemsPerPage'] ?? 10,
            'search'         => $search,
            'countries'      => $countries,
            'investors'      => $investors,
            'clients'        => $clients,
            'client_filter'  => $client_filter,
            'investor_filter' => $investor_filter,
            'country_filter' => $country_filter,
            'from_date'      => $roi_date,
        ]);
    }
    // public function projectview()
    //     {
    //         $project_id = $this->request->getGet('id') ?? $this->request->getPost('id') ?? null;

    //         if (!$project_id) {
    //             session()->setFlashdata('error', 'Project ID is missing.');
    //             return redirect('projectlist');
    //         }

    //         $response = $this->apiCall->get(base_url('api/project_details_data'), [
    //             'query' => ['id' => $project_id]
    //         ]);

    //         $result = json_decode($response->getBody(), true);

    //         if (!$result || $result['status'] === false) {
    //             session()->setFlashdata('error', $result['message'] ?? 'Error fetching project details.');
    //             return redirect('projectlist');
    //         }

    //         return view('investment/viewproject', [
    //             'projects' => $result['data'],
    //             'investments' => $result['total_investment'],
    //             'investors'   => $investors,
    //         ]);
    //     }
    //     public function editROICollection()
    //     {
    //         $id = $this->request->getGet('id');

    //         try {
    //             $response = $this->apiCall->get(base_url('api/getEditROICollection'), [
    //                 'query' => [
    //                     'id' => $id
    //                 ]
    //             ]);

    //             $result = json_decode($response->getBody(), true);
    //         } catch (\Exception $e) {
    //             return redirect()->to('listROI')->with('error', 'API request failed: ' . $e->getMessage());
    //         }

    //         if (empty($result['roi'])) {
    //             return redirect()->to('listROI')->with('error', 'ROI Collection not found.');
    //         }

    //         return view('investment/editROICollection', [
    //             'roi' => $result['roi'],
    //         ]);
    //     }
    //     public function get_ROI_Collections($roi_id = null)
    //     {

    //         $tableName = 'tbl_roi_collections roic';
    //         // Join tables
    //         $joins = [
    //             'tbl_investment inv'                   => 'roic.investment_id = inv.id',
    //             'tbl_ethicb_profile AS investor'       => 'investor.id = roic.investor_id AND investor.customer_type = 0',
    //             'tbl_ethicb_profile AS client'         => 'client.id = roic.investee_id AND client.customer_type = 1',
    //             'tbl_client_projects pjct'           => 'pjct.id = inv.project_id',
    //         ];

    //         // Select columns
    //         $columns = [
    //             'roic.id AS roi_id',
    //             'roic.roi_record_id',
    //             'roic.investment_id',
    //             'roic.reference_no',
    //             'roic.investor_id',
    //             'roic.investee_id',
    //             'roic.roi_received_date',
    //             'roic.investee_project_id AS project_id',
    //             'roic.payout_method',

    //             'roic.status',
    //             'roic.roi_date',


    //             'inv.investment_date',

    //             'pjct.project_name',
    //             'pjct.roi_type',
    //             'pjct.roi_frequency',
    //             'pjct.investee_roi_value',

    //             'investor.customer_name AS investor_name',
    //             'investor.office_number AS investor_contact',

    //             'client.customer_name AS investee_name',
    //             'client.office_number AS investee_contact',
    //         ];

    //         // Conditions
    //         $conditions = ['roic.id' => $roi_id];

    //         // Get paginated data
    //         $roiCollections = $this->model->getJoinedData(
    //             $tableName,
    //             $joins,
    //             $columns,
    //             $conditions,
    //             'array',

    //         );

    //         // Return to view
    //         return view('investment/editROICollection', [
    //             'roi' => $roiCollections,
    //         ]);
    //     }


    //     public function update_ROI_form($roi_id = null)
    // {
    //     $tableName = 'tbl_roi_collections';

    //     $data = [
    //         'added_by'             => session()->get('user_id') ?? 1,
    //         'ip_address'           => $this->request->getIPAddress(),
    //         'roi_record_id'        => $this->request->getPost('roi_record_id'),
    //         'reference_no'         => $this->request->getPost('reference_no'),
    //         'investor_id'          => $this->request->getPost('investor_id'),
    //         'investee_id'          => $this->request->getPost('investee_id'),
    //         'investee_project_id'  => $this->request->getPost('project_id'),
    //         'payout_method'        => $this->request->getPost('payout_method'),
    //         'roi_date'             => $this->request->getPost('roi_date'),
    //         'roi_received_date'    => $this->request->getPost('roi_received_date'),
    //         // Add any other fields as needed
    //     ];


    //     $conditions = ['id' => $roi_id];

    //     $updateResult = $this->model->updateRecord($tableName, $data, $conditions);

    //     if ($updateResult) {
    //         return redirect('list_ROICollections');
    //     } else {
    //         return redirect()->back()->with('error', 'Failed to update ROI record.');
    //     }
    // }
    public function editROICollection()
    {
        $id = $this->request->getGet('id');

        try {
            $response = $this->apiCall->get(base_url('api/getEditROICollection'), [
                'query' => [
                    'id' => $id
                ]
            ]);

            $result = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return redirect()->to('listROI')->with('error', 'API request failed: ' . $e->getMessage());
        }

        if (empty($result['roi'])) {
            return redirect()->to('listROI')->with('error', 'ROI Collection not found.');
        }

        return view('investment/editROICollection', [
            'roi' => $result['roi'],
        ]);
    }
    public function update_ROI_form()
    {
        try {
            // Make API call to update ROI
            $response = $this->apiCall->post(base_url('api/updateROI'), [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'API call failed: ' . $e->getMessage());
        }

        if (!empty($result['status'])) {
            return redirect()->to('list_ROICollections')->with('success', $result['message']);
        } else {
            return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Failed to update ROI record.');
        }
    }
    public function projectview()
    {
        $id = $this->request->getGet('id');
        if (!$id) {
            return redirect()->back()->with('error', 'Invalid Project ID.');
        }

        $apiUrl = site_url("api/getProjectDetails/$id");
        $response = $this->apiCall->get($apiUrl);
        $result = json_decode($response->getBody(), true);

        if (!$result || $result['status'] !== 'success') {
            return view('investment/viewproject', [
                'projects' => [],
                'investments' => [],
                'investors' => [],
                'error' => 'Unable to load project details.'
            ]);
        }

        return view('investment/viewproject', [
            'projects' => $result['projects'],
            'investments' => $result['investments'],
            'investors' => $result['investors']
        ]);
    }
    // public function view_ROI_Details()
    // {
    //     $roi_id = $this->request->getGet('id');

    //     $tableName = 'tbl_roi_collections rc';
    //     $joins = [


    //         'tbl_ethicb_profile AS investor' => 'investor.id = rc.investor_id AND investor.customer_type = 0',
    //         'tbl_ethicb_profile AS client'   => 'client.id = rc.investee_id AND client.customer_type = 1',
    //         'tbl_investment inmt' => 'inmt.id =  rc.investment_id',
    //         'tbl_client_projects pjct' => 'pjct.customer_id = client.id',

    //     ];

    //     $columns = [
    //         'rc.roi_record_id',
    //         'rc.investment_id',

    //         'inmt.investment_date',

    //         'inmt.client_id AS investee_id',

    //         'pjct.project_name AS project_name',
    //         'pjct.payout_method AS payout_method',
    //         'pjct.roi_type AS roi_type',
    //         'pjct.roi_date AS roi_date',
    //         'rc.roi_received_date AS roi_received_date',
    //         'pjct.roi_frequency AS roi_frequency',
    //         'pjct.id AS project_id',
    //         'pjct.investee_roi_value AS investee_roi_value',
    //         'pjct.agency_roi_value AS agency_roi_value',

    //         'investor.id AS investor_id',
    //         'investor.customer_name AS investor_name',
    //         'investor.office_number AS investor_contact',

    //         'client.customer_name AS investee_name',
    //         'client.office_number AS investee_contact',
    //     ];


    //     $condition = ['rc.id' =>  $roi_id];
    //     $data = $this->model->getJoinedData(
    //         $tableName,
    //         $joins,
    //         $columns,
    //         $condition,
    //         'array',
    //         '',
    //         []
    //     );

    //     $investor_roi_value = $data[0]['investee_roi_value'] - $data[0]['agency_roi_value'];

    //     return view('investment/ROIview', [
    //         'roiData' => $data,
    //         'roi_value' => $investor_roi_value
    //     ]);
    // }

    public function view_ROI_Details()
    {
        $roi_id = $this->request->getGet('id') ?? $this->request->getPost('id') ?? null;

        if (!$roi_id) {
            session()->setFlashdata('error', 'ROI ID is missing.');
            return redirect('investmentlist');
        }

        $response = $this->apiCall->get(base_url('api/roi_details_data'), [
            'query' => ['id' => $roi_id]
        ]);

        $result = json_decode($response->getBody(), true);

        if (!$result || $result['status'] === false) {
            session()->setFlashdata('error', $result['message'] ?? 'Error fetching ROI details.');
            return redirect('investmentlist');
        }

        return view('investment/ROIview', [
            'roiData' => $result['data'],
            'roi_value' => $result['roi_value']
        ]);
    }

    // public function delete_ROI()
    // {
    //     // Step 1: Get ID from the AJAX request
    //     $id = $this->request->getPost('id');

    //     $tableName = 'tbl_roi_collections'; // Table name

    //     // Step 2: Data to update
    //     $data = [
    //         'status' => 1
    //     ];

    //     $conditions = ['id' => $id];

    //     // Step 3: Call the update function from GeneralModel
    //     $updateStatus = $this->model->updateRecord($tableName, $data, $conditions);

    //     // Step 4: Return JSON response
    //     if ($updateStatus) {
    //         return $this->response->setJSON(['status' => 'success', 'roi_id' => $id]);
    //     } else {
    //         return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to delete record']);
    //     }
    // }
    public function delete_ROI()
    {
        $id = $this->request->getPost('id') ?? $this->request->getGet('id') ?? null;

        if (!$id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ROI ID is missing.']);
        }

        $response = $this->apiCall->post(base_url('api/delete_roi_data'), [
            'form_params' => ['id' => $id]
        ]);

        $result = json_decode($response->getBody(), true);

        if (!$result || $result['status'] === false) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $result['message'] ?? 'Failed to delete ROI record.'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'roi_id' => $id,
            'message' => $result['message']
        ]);
    }
    // public function delete_investor()
    // {
    //     $id = $this->request->getGet('id'); // for ?id=123
    //     $conditions = ['id' => $id];
    //     $data = ['status' => 1];
    //     // Get the investor's profile ID
    //     $investor = $this->model->get_specific_columns('tbl_ethicb_profile', 'profile_id', $conditions);
    //     if (empty($investor)) {
    //         return $this->response->setJSON([
    //             'success' => false,
    //             'message' => 'Investor not found.'
    //         ]);
    //     }

    //     $inv_id = $investor[0]['profile_id'];
    //     // Get the account ID linked to the profile
    //     $account = $this->model->get_specific_columns('tbl_account', 'id', ['profile_id' => $inv_id]);
    //     if (empty($account)) {
    //         return $this->response->setJSON([
    //             'success' => false,
    //             'message' => 'Investor account not found.'
    //         ]);
    //     }

    //     $account_id = $account[0]['id'];

    //     // Check if there are any pending debit transactions
    //     $isTransacted = $this->model->get_specific_columns('tbl_transactions_sub', 'id', ['acc_id' => $account_id, 'status' => 0,'credit!=' => 'debit',]);

    //     if (!empty($isTransacted)) {
    //         return $this->response->setJSON([
    //             'success' => false,
    //             'message' => 'Cannot delete the profile due to pending debit transactions.'
    //         ]);
    //     }

    //     // Perform soft delete (status update)
    //     $result = $this->model->updateRecord('tbl_ethicb_profile', $data, $conditions);

    //     if ($result) {
    //         return $this->response->setJSON([
    //             'success' => true,
    //             'message' => 'Investor deleted successfully.'
    //         ]);
    //     } else {
    //         return $this->response->setJSON([
    //             'success' => false,
    //             'message' => 'Failed to delete the investor.'
    //         ]);
    //     }
    // }





    public function getInvestments($type, $id)
    {
        $columns = ['investment_id', 'reference_no', 'project_id'];

        $conditions = ($type == 1)
            ? ['investee_id' => $id]
            : ['investor_id' => $id];

        $results = $this->model->getJoinedData('tbl_investment', [], $columns, $conditions);

        return $this->response->setJSON($results);
    }
    public function getProjectName($investmentId, $projectId)
    {
        // Fetch project from tbl_investee_project using project ID
        $columns = ['id', 'project_name'];
        $conditions = ['id' => $projectId];

        $result = $this->model->getJoinedData('tbl_investee_projects', [], $columns, $conditions, 'row');

        if ($result) {
            return $this->response->setJSON(['project_name' => $result['project_name']]);
        } else {
            return $this->response->setJSON(['project_name' => 'Not Found']);
        }
    }


    // public function investor_report()
    // {
    //     $mainTable = 'tbl_investment';

    //     // Join tbl_investment with tbl_ethicb_profile (investors)
    //     $builder = $this->model->db->table($mainTable);
    //     $builder->select([
    //         'investor.id AS investor_id',
    //         'tbl_investment.amount',
    //         'investor.customer_name AS investor_name',
    //         'investor.email',
    //         'COUNT(tbl_investment.id) AS total_investments',
    //         'SUM(tbl_investment.amount) AS total_amount',
    //         'SUM(CASE WHEN tbl_investment.maturity_date > CURDATE() THEN 1 ELSE 0 END) AS active_investments',
    //         'SUM(CASE WHEN tbl_investment.maturity_date < CURDATE() THEN 1 ELSE 0 END) AS overdue_payments'
    //     ]);
    //     $builder->join('tbl_ethicb_profile AS investor', 'investor.id = tbl_investment.investor_id AND investor.customer_type = 0');
    //     $builder->where('tbl_investment.status', 0);
    //     $builder->groupBy('investor.id');  // Use alias here

    //     $investors = $builder->get()->getResultArray();

    //     // Summary totals
    //     $totalInvestors = count($investors);
    //     $totalAmount = array_sum(array_column($investors, 'total_amount'));
    //     $totalOverdue = array_sum(array_column($investors, 'overdue_payments'));

    //     return view('investment/investor_report', [
    //         'investors' => $investors,
    //         'totalInvestors' => $totalInvestors,
    //         'totalInvestmentAmount' => '$' . number_format($totalAmount, 2),
    //         'totalOverdue' => $totalOverdue,
    //     ]);
    // }
    public function investor_report()
    {
        try {
            $response = $this->apiCall->get(base_url('api/investor_report'));
            $result = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'API Error: ' . $e->getMessage());
        }

        if (!empty($result['status'])) {
            return view('investment/investor_report', [
                'investors' => $result['data']['investors'],
                'totalInvestors' => $result['data']['total_investors'],
                'totalInvestmentAmount' => '$' . number_format($result['data']['total_investment_amount'], 2),
                'totalOverdue' => $result['data']['total_overdue_payments'],
            ]);
        } else {
            return redirect()->back()->with('error', $result['message'] ?? 'Failed to fetch report');
        }
    }
    public function delete_project($id)
    {
        if (!$id) {
            return $this->response->setJSON(['success' => false, 'message' => 'Missing project ID.']);
        }

        // Call API to perform soft delete
        $response = $this->apiCall->post(base_url("api/delete_project/$id"));

        $result = json_decode($response->getBody(), true);

        return $this->response->setJSON([
            'success' => $result['success'] ?? false,
            'message' => $result['message'] ?? 'Unable to delete project.'
        ]);
    }
    public function projectedit()
    {
        $id = $this->request->getGet('id');
        if (!$id) {
            return redirect()->back()->with('error', 'Project ID is missing.');
        }

        // Call API to get project data
        $response = $this->apiCall->get(
            base_url("api/project_data/$id")
        );


        // Decode API response
        $result = json_decode($response->getBody(), true);

        if (!$result || $result['status'] !== 'success') {
            return redirect()->back()->with('error', 'Unable to fetch project data.');
        }

        $project = $result['project'];
        $docs = $result['documents'];

        // Map relevant data for view
        $projectDetails = [
            'id' => $project['id'],
            'project_name' => $project['project_name'],
            'start_date' => $project['start_date'],
            'maturity_date' => $project['maturity_date'],
            'roi_date' => $project['roi_date'],
            'investorCount' => $project['investorCount'],
            'customer_name' => $project['customer_name'],
            'building_no' => $project['building_no'],
            'street_name' => $project['street_name'],
            'city' => $project['city'],
            'investee_roi_value' => $project['investee_roi_value'],
            'project_description' => $project['project_description'],


        ];
        return view('investment/edit_project', [
            'projects' => $projectDetails,
            'docs' => $docs,
            'investee' => [['id' => $project['customer_id'], 'customer_name' => $project['customer_name']]],
            'showDropdown' => false
        ]);
    }

    //     public function updateProjectSubmit()
    // {
    //     helper(['form', 'url']);

    //     $client = \Config\Services::curlrequest();

    //     // Collect form data
    //     $formData = [
    //         'project_name'        => $this->request->getPost('project_name'),
    //         'investee_id'         => $this->request->getPost('investee_id'),
    //         'start_date'          => $this->request->getPost('start_date'),
    //         'maturity_date'       => $this->request->getPost('maturity_date'),
    //         'roi_type'            => $this->request->getPost('roi_type'),
    //         'investee_roi_value'  => $this->request->getPost('investee_roi_value'),
    //         'roi_frequency'       => $this->request->getPost('roi_frequency'),
    //         'investment_term'     => $this->request->getPost('investment_term'),
    //     ];

    //     $projectId = $this->request->getPost('project_id'); // Make sure your form includes this hidden field

    //     // API URL (assuming route to your API controller)
    //     $apiUrl = site_url("api/update_project/$projectId");

    //     try {
    //         $response = $client->post($apiUrl, [
    //             'form_params' => $formData
    //         ]);

    //         $result = json_decode($response->getBody(), true);

    //         if ($result['status'] === 'success') {
    //             return redirect()->to(site_url('projectlist'))->with('success', $result['message']);
    //         } else {
    //             return redirect()->back()->with('error', $result['message']);
    //         }

    //     } catch (\Exception $e) {
    //         return redirect()->back()->with('error', 'API request failed: ' . $e->getMessage());
    //     }
    // }
    // public function updateProjectSubmit()
    // {
    //     try {
    //         $projectId = $this->request->getPost('project_id'); // Ensure form includes this field

    //         if (!$projectId) {
    //             return redirect()->back()->withInput()->with('error', 'Missing project ID');
    //         }

    //         // Send form data to the API
    //         $response = $this->apiCall->post(base_url("api/update_project/$projectId"), [
    //             'form_params' => $this->request->getPost()
    //         ]);

    //         $result = json_decode($response->getBody(), true);

    //     } catch (\Exception $e) {
    //         return redirect()->back()->withInput()->with('error', 'API call failed: ' . $e->getMessage());
    //     }

    //     // Redirect based on API response
    //     if (!empty($result['status']) && $result['status'] === 'success') {
    //         return redirect()->to('projectlist')->with('success', $result['message']);
    //     } else {
    //         return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Project update failed');
    //     }
    // }
    public function updateProjectSubmit()
    {
        try {
            $projectId = $this->request->getPost('project_id');

            if (!$projectId) {
                return redirect()->back()->withInput()->with('error', 'Missing project ID');
            }

            // API call
            $response = $this->apiCall->post(base_url("api/update_project/$projectId"), [
                'form_params' => $this->request->getPost()
            ]);

            $body = $response->getBody();
            $result = json_decode($body, true);

            // Debug log (optional)
            // log_message('debug', 'API response: ' . $body);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception('Invalid JSON returned from API: ' . json_last_error_msg());
            }

            // If API says success
            if (!empty($result['status']) && $result['status'] === 'success') {
                return redirect()->to('projectlist')->with('success', $result['message']);
            }

            // API returned error
            return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Unknown error');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }









    public function saveBusinessType()
    {
        $business_name = $this->request->getPost('business_name');

        if (empty($business_name)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Business Type name is required.'
            ]);
        }

        $client = \Config\Services::curlrequest();

        try {
            $response = $client->request('POST', base_url('api/saveBusinessType'), [
                'form_params' => [
                    'business_name' => $business_name
                ]
            ]);

            $result = json_decode($response->getBody(), true);

            return $this->response->setJSON($result);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'API Error: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }



    public function saveIndustryType()
    {
        $industryType = $this->request->getPost('industry_type');
        $apiUrl = base_url('api/saveIndustryType');

        $client = \Config\Services::curlrequest();

        try {
            $response = $client->request('POST', $apiUrl, [
                'form_params' => [
                    'industry_type' => $industryType
                ]
            ]);

            $result = json_decode($response->getBody(), true);

            // ✅ Always return JSON
            return $this->response->setJSON($result);
        } catch (\Exception $e) {
            // ✅ Also return JSON on failure
            return $this->response->setJSON([
                'status' => false,
                'message' => 'API Error: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }



    public function document_delete()
    {
        $documentId = $this->request->getJSON(true)['document_id'] ?? null;

        if (!$documentId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document ID is required.'
            ]);
        }

        try {
            $client = \Config\Services::curlrequest();

            $response = $client->post(base_url('api/document-delete'), [
                'headers' => ['Content-Type' => 'application/json'],
                'body'    => json_encode(['document_id' => $documentId])
            ]);

            $result = json_decode($response->getBody(), true);

            return $this->response->setJSON([
                'success' => $result['success'] ?? false,
                'message' => $result['message'] ?? 'Unknown response'
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'API call failed: ' . $e->getMessage()
            ]);
        }
    }
    public function delete_contact()
    {
        $contactId = $this->request->getJSON(true)['contact_id'] ?? null;

        if (!$contactId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Contact ID is required.'
            ]);
        }

        try {
            $client = \Config\Services::curlrequest();

            $response = $client->post(base_url('api/contact-delete'), [
                'headers' => ['Content-Type' => 'application/json'],
                'body'    => json_encode(['contact_id' => $contactId])
            ]);

            $result = json_decode($response->getBody(), true);

            return $this->response->setJSON([
                'success' => $result['success'] ?? false,
                'message' => $result['message'] ?? 'Unknown response'
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'API call failed: ' . $e->getMessage()
            ]);
        }
    }
    public function delete_website()
    {
        $webId = $this->request->getJSON(true)['web_id'] ?? null;

        if (!$webId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Website ID is required.'
            ]);
        }

        try {
            $client = \Config\Services::curlrequest();

            $response = $client->post(base_url('api/website-delete'), [
                'headers' => ['Content-Type' => 'application/json'],
                'body'    => json_encode(['web_id' => $webId])
            ]);

            $result = json_decode($response->getBody(), true);

            return $this->response->setJSON([
                'success' => $result['success'] ?? false,
                'message' => $result['message'] ?? 'Unknown response'
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'API call failed: ' . $e->getMessage()
            ]);
        }
    }
}
