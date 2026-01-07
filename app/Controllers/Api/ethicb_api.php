<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController; // or BaseController if not using REST

use App\Models\ethicb_model;



class ethicb_api extends ResourceController
{
    protected $model;
    protected $db;
    public function __construct()
    {
		
   //$this->session = \Config\Services::session();
    }
	
	



  private function setupDatabaseConnection($username,$password,$database) {

    $newDBConfig = [
        'DSN'      => '',
        'hostname' => 'localhost',  
        'username' => $username, 
        'password' => $password, 
        'database' => $database,
        'DBDriver' => 'MySQLi',  
    ];

    return \Config\Database::connect($newDBConfig);
}

private function initRequestContext()
{
  

    $db = $this->setupDatabaseConnection('root', '', "EthicfinDB");
    $this->db = $db;
    $this->model = new \App\Models\ethicb_model($db);
}

public function test()
   {
   //   $this->model = new ethicb_model();
    $init = $this->initRequestContext();
       $name = $this->request->getPost('name') ?? '';
        $date = $this->request->getPost('date') ?? '';
        $ip_address = $this->request->getPost('ip_address');
        $date_time = $this->request->getPost('date_time');
        $status = $this->request->getPost('status');

        $testdata =[
            'name'=>$name,
            'date'=>$date,
            'ip_address'=>$ip_address,
            'date_time'=>$date_time,
            'status'=>$status,
        ];


        $testid = $this->model->insert_to_tb('ethicfin_api_test', $testdata);

        return $this->response->setJSON([
            'result'         => $testid,
            'status'     =>'success',
        ]);
    }

       public function getInvestmentList()
    {
        $init = $this->initRequestContext();
        // Get filter parameters from GET
        $search = $this->request->getGet('search') ?? '';
        $status = $this->request->getGet('status') ?? '';
        $maturityStatus = $this->request->getGet('maturity_status');
        $maturityRange = $this->request->getGet('maturity_range');
        $paymentStatus = $this->request->getGet('payment_status');
        $currency = $this->request->getGet('currency');
        $roiType = $this->request->getGet('roi_type');
        $fromDate = $this->request->getGet('from_date');
        $toDate = $this->request->getGet('to_date');

        $currentPage = (int)($this->request->getGet('page-nr') ?? 1);
        $rows_per_page = 10;
        $start = ($currentPage - 1) * $rows_per_page;
        $today = date('Y-m-d');

        // Base table and joins
        $mainTable = 'tbl_investment invmts';
        $joins = [
            'tbl_ethicb_profile AS investor' => 'investor.id = invmts.investor_id AND investor.customer_type = 0',
            'tbl_ethicb_profile AS investee' => 'investee.id = invmts.client_id AND investee.customer_type = 1',
            'tbl_client_projects AS pjct'    => 'pjct.id = invmts.project_id',
        ];

        $columns = [
            'invmts.*',
            'pjct.project_name',
            'pjct.payout_method',
            'pjct.roi_type',
            'invmts.roi_date as inv_roi_date',
            'pjct.roi_frequency',
            'pjct.id AS project_id',
            'pjct.investee_roi_value',
            'pjct.agency_roi_value',
            '(pjct.investee_roi_value - pjct.agency_roi_value) AS roi_difference',
            'pjct.maturity_date as project_maturity_date',

            'investor.id AS investor_id',
            'investor.customer_name AS investor_name',
            'investor.office_number AS investor_contact',

            'investee.id AS investee_id',
            'investee.customer_name AS investee_name',
            'investee.office_number AS investee_contact',
        ];

        // WHERE conditions
        $conditions = [];
        $conditions['invmts.status'] = ($status !== null && $status !== '') ? $status : 0;
        $roiPending = $this->request->getGet('roi_pending');

        if ($currency) {
            $conditions['invmts.currency'] = $currency;
        }
        if ($fromDate) {
            $conditions['invmts.investment_date >='] = $fromDate;
        }
        if ($toDate) {
            $conditions['invmts.investment_date <='] = $toDate;
        }
        if ($roiType) {
            $conditions['pjct.roi_type'] = $roiType;
        }

        // Maturity range filter
        if ($maturityRange === 'next30') {
            $next30Days = date('Y-m-d', strtotime('+30 days'));
            $conditions['invmts.maturity_date >='] = $today;
            $conditions['invmts.maturity_date <='] = $next30Days;
            $conditions['invmts.status'] = 0;
        }

        // Initial DB fetch
        $investments = $this->model->getJoinedDataPagination(
            $mainTable,
            $joins,
            $columns,
            $conditions,
            'array',
            '',
            ['invmts.id' => 'DESC']
        );
        // 🔁 Add final_roi_date for each investment
        foreach ($investments as $key => $investment) {
            $maxNextRoiDate = $this->model->getLatestFieldValue(
                'tbl_roi_collections',
                'next_roi_date',
                ['investment_id' => $investment['id']]
            );
            $investment['final_roi_date'] = $maxNextRoiDate ?: $investment['inv_roi_date'];
            $investments[$key] = $investment;
        }

        // PHP-level filtering
        $filteredInvestments = [];

        foreach ($investments as $investment) {
            $matches = true;
            if (!empty($search)) {
                $searchLower = strtolower($search);
                $matches = (
                    stripos(strtolower($investment['investor_name'] ?? ''), $searchLower) !== false ||
                    stripos(strtolower($investment['investee_name'] ?? ''), $searchLower) !== false ||
                    stripos(strtolower($investment['project_name'] ?? ''), $searchLower) !== false
                );
            }

            if ($matches && !empty($maturityStatus) && $maturityRange !== 'next30') {
                $isMatured = isset($investment['maturity_date']) && $investment['maturity_date'] < $today;
                if ($maturityStatus === 'matured' && !$isMatured) $matches = false;
                if ($maturityStatus === 'active' && $isMatured) $matches = false;
            }

            if ($matches && !empty($paymentStatus)) {
                $isFullyPaid = isset($investment['balance_amount']) && ($investment['balance_amount'] == 0 || $investment['balance_amount'] === null);
                if ($paymentStatus === 'fully_paid' && !$isFullyPaid) {
                    $matches = false;
                }
                if ($paymentStatus === 'partially_paid' && $isFullyPaid) {
                    $matches = false;
                }
            };

            if ($matches && !empty($roiPending)) {
                $roiDateToUse = $investment['final_roi_date'];

                $showPendingRoi = (
                    isset($roiDateToUse) &&
                    $roiDateToUse !== '0000-00-00' &&
                    $roiDateToUse < $today
                );

                if ($roiPending === 'yes' && !$showPendingRoi) $matches = false;
                if ($roiPending === 'no' && $showPendingRoi) $matches = false;
            }


            if ($matches) {
                $filteredInvestments[] = $investment;
            }
        }

        // Pagination
        $totalFiltered = count($filteredInvestments);
        $totalPages = ($totalFiltered > 0) ? ceil($totalFiltered / $rows_per_page) : 1;

        if ($currentPage > $totalPages && $totalPages > 0) {
            $currentPage = $totalPages;
            $start = ($currentPage - 1) * $rows_per_page;
        }

        $pagedInvestments = array_slice($filteredInvestments, $start, $rows_per_page);

        return $this->response->setJSON([
            'investmentData' => $pagedInvestments,
            'totalPages'     => (int)$totalPages,
            'currentPage'    => (int)$currentPage,
            'rowsPerPage'    => (int)$rows_per_page,
            'search'         => (string)$search,
        ]);
    }

    public function getInvesteeList()
    {
        $init = $this->initRequestContext();
        $industryFilter = $this->request->getGet('industry_type');
        $businessFilter = $this->request->getGet('business_type');
        $search = $this->request->getGet('search') ?? '';
        $currentPage = (int) ($this->request->getGet('page-nr') ?? 1);
        $rows_per_page = 10;
        $start = ($currentPage - 1) * $rows_per_page;

        $mainTable = 'tbl_ethicb_profile';
        $joins = [
            'tbl_industry_type' => 'tbl_industry_type.id = tbl_ethicb_profile.industry_id',
            'tbl_business_type' => 'tbl_business_type.id = tbl_ethicb_profile.business_id'
        ];

        $conditions = [
            'tbl_ethicb_profile.status' => 0,
            'tbl_ethicb_profile.customer_type' => 1
        ];

        if (!empty($industryFilter)) {
            $conditions['tbl_ethicb_profile.industry_id'] = $industryFilter;
        }

        if (!empty($businessFilter)) {
            $conditions['tbl_ethicb_profile.business_id'] = $businessFilter;
        }

        $columns = 'tbl_ethicb_profile.*, tbl_industry_type.industry_type, tbl_business_type.business_name';

        $allData = $this->model->getJoinedData(
            $mainTable,
            $joins,
            $columns,
            $conditions,
            'array',
            '',
            ['tbl_ethicb_profile.datetime' => 'DESC']
        );

        if (!empty($search)) {
            $allData = array_filter($allData, function ($item) use ($search) {
                return (
                    stripos($item['customer_name'], $search) !== false ||
                    stripos($item['registration_no'], $search) !== false ||
                    stripos($item['email'], $search) !== false
                );
            });
            $allData = array_values($allData);
        }

        $totalItems = count($allData);
        $totalPages = ($totalItems > 0) ? ceil($totalItems / $rows_per_page) : 1;

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $pagedData = array_slice($allData, $start, $rows_per_page);

        // Fetch dropdown data inside the same API method
        $industryList = $this->model->get_specific_columns(
            'tbl_industry_type',
            ['id', 'industry_type']
        );

        $businessList = $this->model->get_specific_columns(
            'tbl_business_type',
            ['id', 'business_name'],
            ['status' => 0]
        );

        return $this->response->setJSON([
            'leadData'       => $pagedData,
            'totalPages'     => (int) $totalPages,
            'currentPage'    => (int) $currentPage,
            'rowsPerPage'    => (int) $rows_per_page,
            'search'         => (string) $search,
            'industries'     => $industryList,
            'businessTypes'  => $businessList,
        ]);
    }


    public function getInvestmentFormData()
    {
        $init = $this->initRequestContext();
        // Generate next reference number (e.g., INVST001)
        $lastRef = $this->model->getMaxFieldValue('tbl_investment', 'reference_no', 'INVST');

        if ($lastRef) {
            $lastNum = (int) substr($lastRef, 5); // Remove 'INVST'
            $nextRef = 'INVST' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nextRef = 'INVST001';
        }

        // Get only investors (customer_type = 0)
        $investors = $this->model->get_specific_columns(
            'tbl_ethicb_profile',
            ['id', 'customer_name'],
            ['status' => 0, 'customer_type' => 0]
        );

        // Get only clients (customer_type = 1)
        $clients = $this->model->get_specific_columns(
            'tbl_ethicb_profile',
            ['id', 'customer_name'],
            ['status' => 0, 'customer_type' => 1]
        );

        // Get currencies from countries table
        $currencies = $this->model->get_specific_columns(
            'tbl_countries',
            ['id', 'currency'],
            ['status' => 0]
        );

        return $this->response->setJSON([
            'reference_no' => $nextRef,
            'investors'    => $investors,
            'clients'      => $clients,
            'currencies'   => $currencies
        ]);
    }


    public function getProjectsByClient()
    {
        $init = $this->initRequestContext();
        $clientId = $this->request->getGet('client_id');

        $where = [
            'customer_id' => $clientId,
            'status'      => 0
        ];

        $columns = 'id, customer_id, start_date, maturity_date, project_name';
        $projects = $this->model->get_specific_columns('tbl_client_projects', $columns, $where);

        foreach ($projects as &$project) {
            $project['start_date'] = !empty($project['start_date']) ? date('Y-m-d', strtotime($project['start_date'])) : null;
            $project['maturity_date'] = !empty($project['maturity_date']) ? date('Y-m-d', strtotime($project['maturity_date'])) : null;
        }

        return $this->response->setJSON($projects);
    }

  
   public function submitInvestmentForm()
    {
        $init = $this->initRequestContext();
        // Handle file uploads
      /*   $agreementDoc = $this->request->getFile('agreement_doc');
        $additionalDocs = $this->request->getFiles('additional_docs');
		 */
		
		$agreementDoc = $this->request->getFile('agreement_doc') ?? null;
		$additionalDocs = $this->request->getFiles('additional_docs') ?? null;


        // Move agreement document to uploads directory
        $agreementFileName = '';
        if ($agreementDoc && $agreementDoc->isValid() && !$agreementDoc->hasMoved()) {
            $agreementFileName = $agreementDoc->getRandomName();
            $agreementDoc->move('uploads/investments', $agreementFileName);
        }

        // Move additional documents
        $additionalDocNames = [];
        if (!empty($additionalDocs)) {
            foreach ($additionalDocs['additional_docs'] as $doc) {
                if ($doc->isValid() && !$doc->hasMoved()) {
                    $docName = $doc->getRandomName();
                    $doc->move('uploads/investments', $docName);
                    $additionalDocNames[] = $docName;
                }
            }
        }

        // Get form data
        $investmentData = [
            'reference_no'       => $this->request->getPost('reference_no'),
            'investment_date'    => $this->request->getPost('investment_date'),
            'investor_id'        => $this->request->getPost('investor_id'),
            'client_id'          => $this->request->getPost('investee_id'),
            'project_id'         => $this->request->getPost('project_id'),
            'maturity_date'      => $this->request->getPost('matured_date'),
            'currency'           => $this->request->getPost('currency'),
            'amount'             => $this->request->getPost('amount'),
            'conversion_rate'    => $this->request->getPost('conversion_rate') ?: null,
            'total_amount'       => $this->request->getPost('total_amount'),
            'payment_status'     => $this->request->getPost('payment_status'),
            'paid_amount'        => $this->request->getPost('paid_amount') ?: null,
            'next_payment_date'  => $this->request->getPost('next_payment_date') ?: null,
            'balance_amount'     => $this->request->getPost('balance_amount') ?: null,
            'doc_id'             => $agreementFileName ?: 0,
			'doc_id2'            => 0,
			'ccrate'             => 0,
            'status'             => 0,
            'payout_method'             => 0,
            'payment_status'             => 0,
            'added_by'           => session()->get('user_id') ?? 1,
            'ip_address'         => $this->request->getIPAddress(),
            'date_time'          => date('Y-m-d H:i:s')
        ];

        // Insert into tbl_investment
        $investmentId = $this->model->insert_to_tb('tbl_investment', $investmentData);
$dbError0 = $this->db->error();
        if ($investmentId) {
            // Insert agreement document into tbl_documents
            if (!empty($agreementFileName)) {
                $this->model->insert_to_tb('tbl_documents', [
                    'investment_id' => $investmentId,
                    'datetime'      => date('Y-m-d H:i:s'),
                    'ip_address'    => $this->request->getIPAddress(),
                    'added_by'      => session()->get('user_id') ?? 1,
                    'status'        => 0,
                    'doc_type'      => 2, // Agreement
                    'document'      => $agreementFileName
                ]);
            }

            // Insert additional documents
            if (!empty($additionalDocNames)) {
                foreach ($additionalDocNames as $docName) {
                    $this->model->insert_to_tb('tbl_documents', [
                        'investment_id' => $investmentId,
                        'datetime'      => date('Y-m-d H:i:s'),
                        'ip_address'    => $this->request->getIPAddress(),
                        'added_by'      => session()->get('user_id') ?? 1,
                        'status'        => 0,
                        'doc_type'      => 3, // Additional
                        'document'      => $docName
                    ]);
                }
            }

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Investment submitted successfully.',
                'investment_id' => $investmentId
            ]);
        }

        return $this->response->setJSON([
            'status'  => false,
            'message' => 'Failed to submit investment' . ($dbError0['message'] ?? '')
        ])->setStatusCode(400);
    }



    public function addPayment()
    {
        $init = $this->initRequestContext();
        // Set response header to JSON

        $this->response->setContentType('application/json');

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
            ])->setStatusCode(400);
        }

        // Fetch current paid amount from DB
        $current = $this->model->get_specific_columns('tbl_investment', ['paid_amount'], ['id' => $investmentId]);
        $existingPaid = (float) ($current[0]['paid_amount'] ?? 0);

        // Add new amount to existing paid
        $updatedPaidAmount = $existingPaid + $paidAmount;

        // Prepare data for update
        $updateData = [
            'paid_amount'       => $updatedPaidAmount,
            'balance_amount'    => $currentBalance,
            'next_payment_date' => $nextPaymentDate
        ];

        // Update record in DB
        $updated = $this->model->updateRecord('tbl_investment', $updateData, ['id' => $investmentId]);

        // Return JSON response
        return $this->response->setJSON([
            'status' => $updated ? 'success' : 'error',
            'message' => $updated ? 'Payment updated successfully.' : 'Failed to update payment.'
        ]);
    }
  
  public function roi_form_data()
    {
        $init = $this->initRequestContext();
        $invest_id = $this->request->getGet('id');

        if (!$invest_id) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'No investment ID was provided.'
            ]);
        }

        // Fetch investment + related data
        $tableName = 'tbl_investment invmts';
        $joins = [
            'tbl_ethicb_profile AS investor' => 'investor.id = invmts.investor_id AND investor.customer_type = 0',
            'tbl_ethicb_profile AS client'   => 'client.id = invmts.client_id AND client.customer_type = 1',
            'tbl_client_projects AS pjct'    => 'pjct.id = invmts.project_id',
        ];

        $columns = [
            'invmts.*',
            'invmts.id AS invest_id',
            'invmts.reference_no',
            'invmts.maturity_date',
            'invmts.investment_date AS inv_date',
            'invmts.amount',
            'invmts.roi_date AS investment_roi_date', // 🔁 use from investment table, not project

            // Project
            'pjct.roi_date',
            'pjct.project_name',
            'pjct.payout_method',
            'pjct.roi_type',
            'pjct.roi_frequency',
            'pjct.id AS project_id',
            'pjct.investee_roi_value',
            'pjct.agency_roi_value',

            // Investor
            'investor.id AS investor_id',
            'investor.customer_name AS investor_name',
            'investor.office_number AS investor_contact',

            // Client
            'client.id AS investee_id',
            'client.customer_name AS investee_name',
            'client.office_number AS investee_contact',
        ];

        $condition = ['invmts.id' => $invest_id, 'invmts.status' => 0];

        $data = $this->model->getJoinedData(
            $tableName,
            $joins,
            $columns,
            $condition,
            'array'
        );

        if (!empty($data)) {
            // Step 1: Try to get MAX(next_roi_date) from roi collections
            $roiRows = $this->model->get_specific_columns(
                'tbl_roi_collections',
                'next_roi_date',
                ['investment_id' => $invest_id]
            );

            $maxNextRoiDate = null;

            foreach ($roiRows as $row) {
                if (!empty($row['next_roi_date'])) {
                    if (!$maxNextRoiDate || strtotime($row['next_roi_date']) > strtotime($maxNextRoiDate)) {
                        $maxNextRoiDate = $row['next_roi_date'];
                    }
                }
            }

            // Step 2: Fallback to investment's roi_date if no next_roi_date found
            $finalRoiDate = $maxNextRoiDate ?: $data[0]['investment_roi_date'];
            $data[0]['final_roi_date'] = $finalRoiDate;


            return $this->response->setJSON([
                'status' => true,
                'data'   => $data
            ]);
        } else {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'No Data For This ID.'
            ]);
        }
    }

  
public function getROICollectionList()
    {
        $init = $this->initRequestContext();
        $request = $this->request;

        // Get filters
        $search = $request->getGet('search');
        $client_filter = $request->getGet('client');
        $investor_filter = $request->getGet('investor');
        $country_filter = $request->getGet('country');
        $roi_date = $request->getGet('roi_date');
        $page = (int) $request->getGet('page') ?: 1;
        $rows_per_page = 10;
        $start = ($page - 1) * $rows_per_page;

        $table = 'tbl_roi_collections roic';

        // Joins
        $joins = [
            'tbl_investment inv' => 'roic.investment_id = inv.id',
            'tbl_ethicb_profile AS investor' => 'investor.id = roic.investor_id AND investor.customer_type = 0',
            'tbl_ethicb_profile AS client'   => 'client.id = roic.investee_id AND client.customer_type = 1'
        ];

        // Columns
        $columns = [
            'inv.reference_no as ref',
            'inv.paid_amount',
            'inv.investment_date AS inv_date',
            'roic.roi_record_id',
            'roic.id AS roi_id',
            'roic.investment_id',
            'roic.roi_received_date',
            'roic.reference_no',
            'investor.customer_name AS investor_name',
            'investor.office_number AS investor_contact',
            'client.customer_name AS client_name',
            'client.office_number AS client_contact'
        ];

        // Conditions
        $conditions = ['roic.status' => 0];

        if (!empty($search)) {
            $escapedSearch = $this->db->escapeLikeString($search);
            $conditions["(investor.customer_name LIKE '%{$escapedSearch}%' 
            OR client.customer_name LIKE '%{$escapedSearch}%' 
            OR roic.roi_record_id LIKE '%{$escapedSearch}%')"] = null;
        }

        if (!empty($client_filter)) {
            $conditions['client.id'] = $client_filter;
        }

        if (!empty($investor_filter)) {
            $conditions['investor.id'] = $investor_filter;
        }

        if (!empty($country_filter)) {
            $conditions['client.country_id'] = $country_filter;
        }

        if (!empty($roi_date)) {
            $conditions['roic.roi_received_date <='] = $roi_date;
        }

        // Fetch data
        $roiCollections = $this->model->getJoinedDataPagination(
            $table,
            $joins,
            $columns,
            $conditions,
            'array',
            '',
            [],
            $rows_per_page,
            $start
        );

        // Get total count for pagination
        $totalItems = $this->model->get_specific_columns($table, ['COUNT(roic.id) AS total_count'], ['roic.status' => 0]);
        $totalItems = $totalItems[0]['total_count'] ?? 0;
        $totalPages = ($totalItems > 0) ? (int) ceil($totalItems / $rows_per_page) : 1;

        // Send JSON response
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $roiCollections,
            'pagination' => [
                'totalItems' => $totalItems,
                'totalPages' => $totalPages,
                'currentPage' => $page,
                'itemsPerPage' => $rows_per_page
            ]
        ]);
    }
 

    public function saveROIForm()
    {
        $init = $this->initRequestContext();
        $tableName = 'tbl_roi_collections';
   $invDate = trim($this->request->getPost('inv_date'));
        // Collect POST data
        $data = [
            'added_by'             => session()->get('user_id') ?? 1,
            'ip_address'           => $this->request->getIPAddress(),
            'roi_record_id'        => $this->request->getPost('roi_record_id'),
            'reference_no'         => $this->request->getPost('reference_no'),
            'investment_id'        => $this->request->getPost('invest_id'),
            'investor_id'          => $this->request->getPost('investor_id'),
            'investee_id'          => $this->request->getPost('investee_id'),
            'investee_project_id'  => $this->request->getPost('project_id'),
            'payout_method'        => $this->request->getPost('payout_method'),
            'roi_received_date'    => $this->request->getPost('roi_received_date'),
            'roi_date'             => $this->request->getPost('inv_date')?? NULL,
            
         
'roi_date' => $invDate ? $invDate : NULL,

            'date_time'            => date('Y-m-d H:i:s')
        ];

        // Insert into DB
        $savedId = $this->model->insert_to_tb($tableName, $data);
$dbError0 = $this->db->error();
        if ($savedId) {
            return $this->response->setJSON([
                'status'   => true,
                'message'  => 'ROI data saved successfully.',
                'roi_id'   => $savedId
            ]);
        }

        return $this->response->setJSON([
            'status'  => false,
            'message' => 'Failed to submit investment' . ($dbError0['message'] ?? '')
        ])->setStatusCode(400);
    }

    public function investor_form_data()
    {

        $init = $this->initRequestContext();




        // Get last reference number
        $lastRef = $this->model->getMaxFieldValue('tbl_ethicb_profile', 'reference_no', 'INVR');

        if ($lastRef) {
            $lastNum = (int)substr($lastRef, 4); // Cut "INVR", get number
            $nextRef = 'INVR' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT); // Proper next value
        } else {
            $nextRef = 'INVR001';
        }

        // Get dropdown data
        $businessTypes = $this->model->get_specific_columns(
            'tbl_business_type',
            ['id', 'business_name'],
            ['status' => 1]
        );

        $industries = $this->model->get_specific_columns(
            'tbl_industry_type',
            ['id', 'industry_type']
        );

        $countries = $this->model->get_specific_columns(
            'tbl_countries',
            ['id', 'name', 'currency'],
            ['status' => 0]
        );
        $managers = $this->model->get_specific_columns(
            'tbl_profile',
            ['id', 'name'],
             ['type' => 1]
        );
        $proofs = $this->model->get_specific_columns(
            'tbl_idcards',
            ['id', 'name'],
            ['status' => 0]
        );

        // Return JSON response
        return $this->response->setJSON([
            'industries'    => $industries,
            'businessTypes' => $businessTypes,
            'reference_no'  => $nextRef,
            'countries'     => $countries,
            'managers'      => $managers,
            'proofs'      => $proofs
        ]);
    }
	
	
	   public function addInvestor()
    {
        $init = $this->initRequestContext();
        helper(['form']);
        $request = $this->request;
        // Step 1: Generate next reference number
        $lastRef = $this->model->getMaxFieldValue('tbl_ethicb_profile', 'reference_no', 'INVR');
        if ($lastRef) {
            $lastNum = (int)substr($lastRef, 4);
            $nextNum = str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nextNum = '001';
        }
        $referenceNo = 'INVR' . $nextNum;
        $customerName = $request->getPost('customer_name');


        // Step 2: Insert profile
        $profileData = [
            'name' => $customerName,
            'parent_profile_id' => 0,
            'branch_id' => 1,
            'type' => 0,
            'profile_type' => 0,
        ];
       $profileId = $this->model->insert_to_tb('tbl_profile', $profileData);
        
  

        // Step 3: Insert account
        $accData = [
            'profile_id' => $profileId,
             'related_acc_id' => 0,
             'company_id' => 1,
             'branch_id' => 1,
             'branch_profile_id' => 0,
             'acc_code' => '',
             'description' => '',
             'subintype' => 0,
             'acc_type' => 0,
             'category' => 0,
             'opening_balance' => 0,
             'ob_type' => 0,
             'ob_debit' => 0,
             'ob_credit' => 0,
             'ob_debit_paid' => 0,
             'ob_credit_paid' => 0,
             'credit_limit' => 0,
             'status' => 0,
            'type' => 1,
            'subtype' => 2,
            'mop' => 1,
            'name' => $request->getPost('customer_name'),
        ];
        $accId = $this->model->insert_to_tb('tbl_account', $accData);
  
     // Step 4: Insert investor details
        $investorData = [
            'profile_id' => $profileId,
            'reference_no' => $referenceNo,
            'customer_name' => $request->getPost('customer_name'),
            'email' => $request->getPost('email'),
            'customer_type' => 0,
            'dial_code' => $request->getPost('country_code'),
            'office_number' => $request->getPost('phone_number'),
            'building_no' => $request->getPost('building_no'),
            'street_name' => $request->getPost('street_name'),
            'district' => $request->getPost('district'),
            'city' => $request->getPost('city'),
            'country' => $request->getPost('country'),
            'pincode' => $request->getPost('pincode'),
            'priority_level' => $request->getPost('priority'),
            'customer_subtype' => $request->getPost('investor_type'),
            'assigned_account_manager' => $request->getPost('assigned_account_manager'),
            'description' => $request->getPost('description'),
            'registration_no'=> '0',
            'website_id'=> '0',
            'bank_id'=> '0',
            'document_id'=> '0',
            'website_id'=> '0',
            
            'added_by' => session()->get('user_id') ?? 1,
            'ip_address' => $request->getIPAddress(),
            'datetime' => date('Y-m-d H:i:s'),
            'status' => 0
        ];
        $investorId = $this->model->insert_to_tb('tbl_ethicb_profile', $investorData);

        // Step 5: Bank details
        $bankData = [
            'profile_id' => $profileId,
            'name' => $request->getPost('customer_name'),
            'branch_name' => $request->getPost('bank_name'),
            'acc_name' => $request->getPost('account_holder_name'),
            'acc_no' => $request->getPost('account_number'),
            'swift_no' => $request->getPost('ifsc_swift_code'),
            'commercial_regno' => '',
            'iban_no' => '',
            'reference_code' => '',
            'type' => 2,
            'status' => 0,
        ];
       $this->model->insert_to_tb('tbl_bankdetails', $bankData);

   
        // Step 6: Documents
        $docTypes = (array) $request->getPost('id_proof_type');
        $documents = $request->getFile('id_proof_document');

        // if (is_array($documents)) {
        //     foreach ($documents as $i => $file) {
        //         $docType = $docTypes[$i] ?? 2;

        //         if ($file && $file->isValid() && !$file->hasMoved()) {
        //             $newName = $file->getRandomName();
        //             $file->move('uploads/documents/', $newName);

                //     // Prepare data for insert
                   
                    // Prepare data for insert
                   // $docData = [
                    //    'profile_id' => $investorId,
                    //    'type'  => $docTypes,
                     //   'image'    => $documents,
                     //   'added_by'    => session()->get('user_id') ?? 1,
                      //  'ip_address'  => $request->getIPAddress(),
                     //   'date_time'    => date('Y-m-d H:i:s'),
                     //   'idcards_id'      => 0,
                     //   'row_id'      => 0,
                   //      'investment_id'      => 0,
                   //     'status'      => 0,
                 //   ];
//log_message('debug', 'Post doc types: ' . print_r($docData, true));
                
// log_message('debug', 'Files: ' . print_r($documents, true));
                    // Insert into tbl_documents
               //     $doc_inserted = $this->model->insert_to_tb('tbl_documents', $docData);
				//	if (! $doc_inserted)
                
                         
    
				if($documents!=NULL OR $documents!="") {
                    $docData = [
                        'profile_id' => $investorId,
                        'type'  => $docTypes,
                        'image'    => $documents,
                        'added_by'    => session()->get('user_id') ?? 1,
                        'ip_address'  => $request->getIPAddress(),
                        'date_time'    => date('Y-m-d H:i:s'),
                        'idcards_id'      => 0,
                        'row_id'      => 0,
                        'investment_id'      => 0,
                        'status'      => 0,
                    ];
					
log_message('debug', 'Post doc types: ' . print_r($docData, true));
                
// log_message('debug', 'Files: ' . print_r($documents, true));
                    // Insert into tbl_documents
                    $doc_inserted = $this->model->insert_to_tb('tbl_documents', $docData);
				//	if (! $doc_inserted)
                
					}      
                
            
        
            $error = $this->db->error();
    log_message('error', 'DB Error: ' . print_r($error, true));




        // Step 7: Websites
        $websiteTypes = $this->request->getPost('website_type');
        $websiteUrls  = $this->request->getPost('website_url');
        if (is_array($websiteUrls)) {
            foreach ($websiteUrls as $i => $url) {
                if (empty($url)) continue;
                $websiteData = [
                    'customer_id' => $investorId,
                    'website_type' => $websiteTypes[$i] ?? '',
                    'website_url' => $url,
                    'added_by' => session()->get('user_id') ?? 1,
                    'ip_address' => $this->request->getIPAddress(),
                    'datetime' => date('Y-m-d H:i:s'),
                ];
                $this->model->insert_to_tb('tbl_website', $websiteData);
            }
        }


        // Step 8: Contacts
        $names       = $request->getPost('contact_name');
        $designs     = $request->getPost('designation');
        $emails      = $request->getPost('contact_email');
        $mobiles     = $request->getPost('contact_mobile');
        $whatsapps   = $request->getPost('contact_whatsapp_no');
        $primaryIdx  = $request->getPost('key_status');

         foreach ($names as $i => $name) {
            if (empty($name)) continue;
            $contactData = [
                'customer_id' => $investorId,
                'name' => $name,
                'designation' => $designs[$i] ?? '',
                'email' => $emails[$i] ?? '',
                'contact_no' => $mobiles[$i] ?? '',
                'whatsapp_number' => $whatsapps[$i] ?? '',
                'is_primary' => $primaryIdx[$i] ?? '0',
                'status' => 0,
                'added_by' => session()->get('user_id') ?? 1,
                'ip_address' => $request->getIPAddress(),
                'date_time' => date('Y-m-d H:i:s')
            ];
            $this->model->insert_to_tb('tbl_customer_contacts', $contactData);
			

        } 
                        					            			//$dbError1 = null;
 {
    $dbError1 = $this->db->error();
}


        // Return JSON success response
        return $this->respond([
            'status' => 'success',
            'message' => 'Investor and contacts added successfully.',
            'db_error' => $dbError1,
            'error' => $error,
            'redirect_url' => base_url('/listinvestor?')
        ]);
    }

	

public function investors_list()
    {
        $init = $this->initRequestContext();
        $search = $this->request->getGet('searchCustomer');
        $type = $this->request->getGet('investor_type');
        $manager = $this->request->getGet('manager');
        $country = $this->request->getGet('country');

        $currentPage = (int) ($this->request->getGet('page-nr') ?? 1);
        $rows_per_page = 100;
        $mainTable = 'tbl_ethicb_profile ep';
        $columns = [
            'ep.*',
            'c.name as country_name',
            'p.id as manager_id',
            'p.name as manager_name'
        ];

        $joins = [
            'tbl_customer_contacts cc' => 'cc.customer_id = ep.id',
            'tbl_countries c'          => 'c.id = ep.country',
            'tbl_profile p'            => 'p.id = ep.assigned_account_manager'
        ];

        $conditions = [
            'ep.status' => 0,
            'ep.customer_type' => 0,
        ];

        if (!empty($search)) {
            $conditions['ep.customer_name LIKE'] = "%$search%";
        }

        if (!empty($type)) {
            switch ($type) {
                case '1':
                    $conditions['ep.customer_subtype'] = 0;
                    break;
                case '2':
                    $conditions['ep.customer_subtype'] = 1;
                    break;
                case '3':
                    $conditions['ep.customer_subtype'] = 2;
                    break;
            }
        }

        if (!empty($manager)) {
            $conditions['ep.assigned_account_manager'] = $manager;
        }

        if (!empty($country)) {
            $conditions['c.id'] = $country;
        }

        $groupBy = ['ep.id'];
        $orderBy = ['ep.id' => 'DESC'];

        $countConditions = [
            'status' => 0,
            'customer_type' => 0
        ];

        $investorsCount = $this->model->get_specific_columns(
            'tbl_ethicb_profile',
            ['COUNT(DISTINCT id) AS total_count'],
            $countConditions
        );

        $totalItems = (int) ($investorsCount[0]['total_count'] ?? 0);
        $totalPages = ceil($totalItems / $rows_per_page);

        $start = ($currentPage - 1) * $rows_per_page;

        $investors = $this->model->getJoinedDataPagination(
            $mainTable,
            $joins,
            $columns,
            $conditions,
            'array',
            $groupBy,
            $orderBy,
            $rows_per_page,
            $start
        );
        $countries = $this->model->get_specific_columns(
            'tbl_countries',
            'id, name',
            ['status' => 0]
        );

        $managers = $this->model->get_specific_columns(
            'tbl_profile',
            ['id as manager_id', 'name'],
            ['type' => 1, 'status' => 0]
        );

        return $this->response->setJSON([
            'investors'       => $investors,
            'totalPages'      => $totalPages,
            'currentPage'     => $currentPage,
            'rowsPerPage'     => $rows_per_page,
            'search'          => $search,
            'countries'       => $countries,
            'managers'        => $managers,
            'investor_type'   => $type,
            'manager_filter'  => $manager,
            'country_filter'  => $country,
        ]);
    }
    
    
 public function investor_view()
    {
        $init = $this->initRequestContext();
        $id = $this->request->getGet('id');

        if (!$id) {
            return $this->fail('Missing investor ID.', 400);
        }

        $joins = [
            'tbl_customer_contacts' => 'tbl_customer_contacts.customer_id = tbl_ethicb_profile.id',
            'tbl_investment' => 'tbl_investment.investor_id = tbl_ethicb_profile.id',
            'tbl_client_projects' => 'tbl_client_projects.id = tbl_investment.project_id',
            'tbl_bankdetails bank' => 'bank.profile_id = tbl_ethicb_profile.profile_id',
            'tbl_countries' => 'tbl_countries.id = tbl_ethicb_profile.country',
            'tbl_profile p' => 'p.id = tbl_ethicb_profile.assigned_account_manager',
        ];

        $columns = [
            'tbl_ethicb_profile.*',
            'tbl_customer_contacts.name',
            'tbl_customer_contacts.designation',
            'tbl_customer_contacts.email AS contact_email',
            'tbl_customer_contacts.contact_no',
            'tbl_customer_contacts.whatsapp_number',
            'bank.branch_name',
            'bank.acc_name',
            'bank.acc_no',
            'bank.swift_no',
            'tbl_client_projects.project_name',
            'tbl_client_projects.start_date',
            'tbl_client_projects.roi_type',
            'tbl_client_projects.maturity_date',
            'tbl_countries.name as country_name',
            'tbl_investment.id as inv_id',
            'tbl_investment.investment_date',
            'tbl_investment.amount',
            'tbl_investment.maturity_date AS investment_maturity_date',
            'tbl_ethicb_profile.customer_name',
            'p.name as assigned_manager',
        ];

        $conditions = ['tbl_ethicb_profile.id' => $id, 'tbl_ethicb_profile.status' => 0];

        $result = $this->model->getJoinedData('tbl_ethicb_profile', $joins, $columns, $conditions);

        if (empty($result)) {
            return $this->failNotFound('Investor not found.');
        }

        $investor = $result[0];
        $contacts = [];
        $projects = [];
        $investments = [];
        $documents = [];           // ✅ Add these
        $websites = [];
        $seenContacts = [];
        $seenProjects = [];
        $seenInvestments = [];
        $seenDocuments = [];       // ✅
        $seenWebsites = [];
        foreach ($result as $row) {
            $contactKey = $row['name'] . '|' . $row['contact_email'] . '|' . $row['contact_no'];
            if (!isset($seenContacts[$contactKey])) {
                $contacts[] = [
                    'name' => $row['name'],
                    'designation' => $row['designation'],
                    'email' => $row['contact_email'],
                    'contact_no' => $row['contact_no'],
                    'whatsapp_number' => $row['whatsapp_number']
                ];
                $seenContacts[$contactKey] = true;
            }

            $projectKey = $row['project_name'] . '|' . $row['start_date'];
            if (!isset($seenProjects[$projectKey])) {
                $projects[] = [
                    'project_name' => $row['project_name'],
                    'start_date' => $row['start_date'],
                    'roi_type' => $row['roi_type'],
                    'maturity_date' => $row['maturity_date']
                ];
                $seenProjects[$projectKey] = true;
            }

            if (!empty($row['investment_date']) && !empty($row['customer_name'])) {
                $investmentKey = $row['inv_id'];
                if (!isset($seenInvestments[$investmentKey])) {
                    $investments[] = [
                        'inv_id' => $row['inv_id'],
                        'investment_date' => $row['investment_date'],
                        'customer_name' => $row['customer_name'],
                        'project_name' => $row['project_name'],
                        'amount' => $row['amount'],
                        'maturity_date' => $row['investment_maturity_date']
                    ];
                    $seenInvestments[$investmentKey] = true;
                }
            }
        }

        // ✅ Get documents
        // $docKey = $row['inv_id'] . '|' . $row['customer_name']; // Use a unique key
        // if (!isset($seenDocuments[$docKey])) {
        //     $docResults = $this->model->get_specific_columns(
        //         'tbl_documents',
        //         ['doc_type', 'proof_type', 'document'],
        //         ['customer_id' => $row['id'], 'status' => 0]
        //     );

        //     foreach ($docResults as $doc) {
        //         $documents[] = [
        //             'doc_type' => $doc['doc_type'],
        //             'proof_type' => $doc['proof_type'],
        //             'document' => ($doc['document']) // Full URL
        //         ];
        //     }

        //     $seenDocuments[$docKey] = true;
        // }


        // ✅ Get websites
        $webKey = $row['inv_id'] . '|' . $row['customer_name'];
        if (!isset($seenWebsites[$webKey])) {
            $webResults = $this->model->get_specific_columns(
                'tbl_website',
                ['website_type', 'website_url'],
                ['customer_id' => $row['id']]
            );

            foreach ($webResults as $web) {
                $websites[] = [
                    'website_type' => $web['website_type'],
                    'website_url' => $web['website_url']
                ];
            }

            $seenWebsites[$webKey] = true;
        }

        return $this->respond([
            'investor' => $investor,
            'contacts' => $contacts,
            'projects' => $projects,
            'investments' => $investments,
            // 'documents' => $documents,
            'websites' => $websites
        ]);
    }
    
    

public function editinvestor()
    {
        $init = $this->initRequestContext();
        $id = $this->request->getGet('id');

        $mainTable = 'tbl_ethicb_profile ep';
        $columns = [
            'ep.id as cust_id',
            'ep.profile_id',
            'ep.customer_name',
            'ep.dial_code',
            'ep.office_number',
            'ep.email',
            'ep.building_no',
            'ep.street_name',
            'ep.city',
            'ep.district',
            'ep.country',
            'ep.pincode',
            'ep.customer_type',
            'ep.customer_subtype',
            'ep.priority_level',
            'ep.reference_no',
            'ep.description',
            'ep.assigned_account_manager',
            'bank.id as bank_id',
            'bank.acc_name',
            'bank.branch_name',
            'bank.acc_no',
            'bank.swift_no',
            'cc.name AS person',
            'cc.designation',
            'cc.email AS personal_mail',
            'cc.contact_no',
            'cc.whatsapp_number',
            'c.id AS country_id',
            'c.name AS country_name',
            'c.currency',
            'p.id as manager_id',
            'p.name as manager_name',
        ];
        $joins = [
            'tbl_customer_contacts cc' => 'cc.customer_id = ep.id',
            'tbl_bankdetails bank' => 'bank.profile_id = ep.profile_id',
            'tbl_countries c' => 'c.id = ep.country',
            'tbl_profile p'   => 'p.id = ep.assigned_account_manager',
        ];


        $conditions = ['ep.status' => 0, 'ep.id' => $id];
        $orderBy = ['ep.id' => $id];

        $result = $this->model->getJoinedData(
            $mainTable,
            $joins,
            $columns,
            $conditions,
            'array',
            '',
            $orderBy
        );

        $countries = $this->model->get_specific_columns(
            'tbl_countries',
            ['id', 'name', 'currency'],
            ['status' => 0]
        );
        // $proofs = $this->model->get_specific_columns(
        //     'tbl_documents',
        //     ['id as doc_id', 'doc_type', 'document', 'proof_type', 'customer_id'],
        //     ['status' => 0, 'customer_id' => $id]
        // );
        $contacts = $this->model->get_specific_columns(
            'tbl_customer_contacts',
            [],
            ['customer_id' => $id, 'status' => 0]
        );
        $websites = $this->model->get_specific_columns(
            'tbl_website',
            [],
            ['customer_id' => $id, 'status' => 0]
        );
        // ✅ Fetch all managers for dropdown
        $managers = $this->model->get_specific_columns(
            'tbl_profile',
            ['id as manager_id', 'name'],
            ['type'=>1,'status'=>0]
        );
        if (!empty($result)) {
            return $this->response->setJSON([
                'status' => true,
                'investor' => $result[0],
                'countries' => $countries,
                //'proofs' => $proofs,
                'managers'  => $managers,    // ✅ all managers for dropdown
                'contacts' => $contacts,
                'websites' => $websites,
            ]);
        } else {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Investor not found',
            ]);
        }
    }




    public function deleteInvestor()
    {
        $init = $this->initRequestContext();
        $id = $this->request->getGet('id');

        if (empty($id)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Investor ID is required.'
            ]);
        }

        $conditions = ['id' => $id];
        $data = ['status' => 1];

        // Get investor profile
        $investor = $this->model->get_specific_columns('tbl_ethicb_profile', 'profile_id', $conditions);

        if (empty($investor)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Investor not found.'
            ]);
        }

        $profile_id = $investor[0]['profile_id'];

        // Get linked account
        $account = $this->model->get_specific_columns('tbl_account', 'id', ['profile_id' => $profile_id]);

        if (empty($account)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Investor account not found.'
            ]);
        }

        $account_id = $account[0]['id'];

        // Check pending debit transactions
        $pendingTransactions = $this->model->get_specific_columns('tbl_transactions_sub', 'id', [
            'acc_id' => $account_id,
            'status' => 0
        ]);

        if (!empty($pendingTransactions)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Cannot delete profile due to pending transactions.'
            ]);
        }

        // Perform soft delete
        $updateResult = $this->model->updateRecord('tbl_ethicb_profile', $data, $conditions);

        return $this->response->setJSON([
            'success' => $updateResult ? true : false,
            'message' => $updateResult ? 'Investor deleted successfully.' : 'Failed to delete investor.'
        ]);
    }

    public function dashboardData()
    {
        $init = $this->initRequestContext();
        $today = date('Y-m-d');
        $range = $this->request->getGet('range') ?? $this->request->getGet('range') ?? 'yearly';

        // Initialize chart variables
        $table = 'tbl_investment';
        $columns = [];
        $groupBy = '';
        $conditions = ['status' => 0, 'maturity_date >=' => $today];
        $fixedLabels = [];
        $labelMap = [];

        // Setup chart parameters by range
        if ($range === 'yearly') {
            $lastYear = date('Y') - 1;
            $conditions = ['YEAR(investment_date)' => $lastYear];
            $columns = ['MONTH(investment_date) as label', 'SUM(total_amount) as total'];
            $groupBy = 'MONTH(investment_date)';
            $fixedLabels = range(1, 12);
            $labelMap = array_combine(range(1, 12), ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']);
        } elseif ($range === 'monthly') {
            $year = date('Y');
            $month = date('m');
            $conditions = ['YEAR(investment_date)' => $year, 'MONTH(investment_date)' => $month];
            $columns = [
                "CASE
                WHEN DAY(investment_date) BETWEEN 1 AND 6 THEN '1-6'
                WHEN DAY(investment_date) BETWEEN 7 AND 12 THEN '7-12'
                WHEN DAY(investment_date) BETWEEN 13 AND 18 THEN '13-18'
                WHEN DAY(investment_date) BETWEEN 19 AND 24 THEN '19-24'
                ELSE '25-end'
            END as label",
                'SUM(total_amount) as total'
            ];
            $groupBy = 'label';
            $fixedLabels = ['1-6', '7-12', '13-18', '19-24', '25-end'];
        } elseif ($range === 'weekly') {
            $startOfWeek = date('Y-m-d', strtotime('sunday last week'));
            $endOfWeek = date('Y-m-d', strtotime('saturday this week'));
            $conditions = "investment_date BETWEEN '$startOfWeek' AND '$endOfWeek'";
            $columns = ['DATE_FORMAT(investment_date, "%W") as label', 'SUM(total_amount) as total'];
            $groupBy = 'DAYOFWEEK(investment_date)';
            $fixedLabels = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        }

        // Fetch chart data
        $data = $this->model->getJoinedData(
            $table,
            [],
            $columns,
            $conditions,
            'array',
            $groupBy
        );
        // Prepare chart response
        $results = array_column($data, 'total', 'label');
        $labels = [];
        $values = [];

        foreach ($fixedLabels as $label) {
            $labels[] = $range === 'yearly' ? ($labelMap[$label] ?? $label) : $label;
            $values[] = isset($results[$label]) ? (float)$results[$label] : 0;
        }
        // Dashboard KPIs
        $today = date('Y-m-d');
        $next30Days = date('Y-m-d', strtotime('+30 days'));

        $totalInvestments = $this->model->get_specific_columns(
            'tbl_investment',
            'COUNT(*) as total',
            ['status' => 0, 'maturity_date >=' => $today]
        )[0]['total'] ?? 0;

        $totalAmount = $this->model->get_specific_columns(
            'tbl_investment',
            'SUM(total_amount) as total',
            ['status' => 0, 'maturity_date >' => $today]
        )[0]['total'] ?? 0;

        $incomeEntries = $this->model->get_specific_columns(
            'tbl_account',
            'id, name',
            ['type' => 2, 'status' => 0],
            '',
            ['id' => 'DESC']
        );

        foreach ($incomeEntries as &$income) {
            $accountId = $income['id'];

            $total = $this->model->get_specific_columns(
                'tbl_transactions_sub',
                'SUM(credit - debit) as amount',
                ['acc_id' => $accountId]
            );

            $income['amount'] = $total[0]['amount'] ?? 0;
        }
        $expenseEntries = $this->model->get_specific_columns(
            'tbl_account',
            'id, name',
            ['type' => 3, 'status' => 0]
        );

        foreach ($expenseEntries as &$expense) {
            $accountId = $expense['id'];

            $total = $this->model->get_specific_columns(
                'tbl_transactions_sub',
                'SUM(debit - credit) as amount',
                ['acc_id' => $accountId]
            );

            $expense['amount'] = $total[0]['amount'] ?? 0;
        }


        $active_investments = $this->model->get_specific_columns(
            'tbl_investment',
            'COUNT(*) as total',
            ['status' => 0, 'maturity_date >' => $today]
        )[0]['total'] ?? 0;

        $activeInvestorsWithMaturedCount = $this->model->get_specific_columns(
            'tbl_investment',
            'COUNT(DISTINCT investor_id) as total',
            ['status' => 0, 'maturity_date >' => $today]
        )[0]['total'] ?? 0;

        $maturingNext30Count = $this->model->get_specific_columns(
            'tbl_investment',
            'COUNT(*) as total',
            [
                'status' => 0,
                'maturity_date >=' => $today,
                'maturity_date <=' => $next30Days
            ]
        )[0]['total'] ?? 0;

        $overdue_payments = $this->model->get_specific_columns(
            'tbl_investment',
            'COUNT(*) as total',
            ['status' => 0, 'maturity_date <' => $today]
        )[0]['total'] ?? 0;

        $investment_distribution = $this->model->getJoinedData(
            'tbl_investment i',
            ['tbl_client_projects ip' => 'ip.id = i.project_id'],
            ['ip.project_name', 'SUM(i.total_amount) as total_investment'],
            ['i.status' => 0],
            'array',
            'ip.project_name'
        );
        $distribution_labels = array_column($investment_distribution, 'project_name');
        $distribution_data = array_column($investment_distribution, 'total_investment');

        // Get all investments ordered by oldest date first
        $all_investments = $this->model->getJoinedData(
            'tbl_investment i',
            ['tbl_ethicb_profile inv' => 'inv.id = i.investor_id', 'tbl_client_projects p'   => 'p.id = i.project_id'],
            'i.*, inv.customer_name,p.project_name',
            [],
            'array',
            '',
            ['i.investment_date' => 'ASC']
        );

        $recent_investments = array_filter($all_investments, function ($investment) {
            return isset($investment['balance_amount']) && $investment['balance_amount'] > 0;
        });

        $recent_investments = array_slice($recent_investments, 0, 5);



        $upcoming_payouts = $this->model->getJoinedData(
            'tbl_roi_collections rc',
            [],
            'rc.id, rc.roi_record_id, rc.investment_id, rc.roi_date, rc.roi_received_date, rc.investee_project_id, rc.investor_id, rc.investee_id, rc.payout_method, rc.reference_no',
            [],
            'array',
            '',
            ['rc.id' => 'ASC']
        );



        $mainTable = 'tbl_investment invmts';
        $joins = [
            'tbl_roi_collections AS roi' => 'roi.investment_id = invmts.id',
        ];
        $columns = [
            'invmts.id',
            'invmts.roi_date',
            'roi.next_roi_date as latest_next_roi_date'
        ];
        $conditions = ['invmts.status' => 0]; // Active investments only

        $investments = $this->model->getJoinedData(
            $mainTable,
            $joins,
            $columns,
            $conditions,
            'array',
            '',
            ['invmts.id' => 'DESC']
        );

        $pendingCount = 0;
        foreach ($investments as $investment) {
            // Use next ROI date if available, otherwise fallback to roi_date
            $finalRoiDate = !empty($investment['latest_next_roi_date'])
                ? $investment['latest_next_roi_date']
                : ($investment['roi_date'] ?? null);

            // Count if pending
            if (!empty($finalRoiDate) && $finalRoiDate < $today) {
                $pendingCount++;
            }
        }

        // Load dashboard view
        return $this->response->setJSON([
            'totalInvestments' => $totalInvestments,
            'totalAmount' => $totalAmount,
            'active_investments' => $active_investments,
            'overdue_payments' => $overdue_payments,
            'recent_investments' => $recent_investments,
            'upcoming_payouts' => $upcoming_payouts,
            'maturingNext30Count' => $maturingNext30Count,
            'distribution_labels' => $distribution_labels,
            'distribution_data' => $distribution_data,
            'activeInvestorsWithMaturedCount' => $activeInvestorsWithMaturedCount,
            'incomeEntries' => $incomeEntries,
            'expenseEntries' => $expenseEntries,
            'labels' => $labels,
            'data' => $values,
            'pendingRoiCount' => $pendingCount
        ]);
    }

    public function roi_details_data()
    {
        $init = $this->initRequestContext();
        $roi_id = $this->request->getGet('id');

        if (!$roi_id) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'ROI ID is required.',
            ]);
        }

        $tableName = 'tbl_roi_collections rc';
        $joins = [
            'tbl_ethicb_profile AS investor' => 'investor.id = rc.investor_id AND investor.customer_type = 0',
            'tbl_ethicb_profile AS client'   => 'client.id = rc.investee_id AND client.customer_type = 1',
            'tbl_investment inmt'            => 'inmt.id = rc.investment_id',
            'tbl_client_projects pjct'       => 'pjct.customer_id = client.id',
        ];

        $columns = [
            'rc.roi_record_id',
            'rc.investment_id',
            'inmt.investment_date',
            'inmt.client_id AS investee_id',
            'pjct.project_name AS project_name',
            'pjct.payout_method AS payout_method',
            'pjct.roi_type AS roi_type',
            'pjct.roi_date AS roi_date',
            'rc.roi_received_date AS roi_received_date',
            'pjct.roi_frequency AS roi_frequency',
            'pjct.id AS project_id',
            'pjct.investee_roi_value AS investee_roi_value',
            'pjct.agency_roi_value AS agency_roi_value',
            'investor.id AS investor_id',
            'investor.customer_name AS investor_name',
            'investor.office_number AS investor_contact',
            'client.customer_name AS investee_name',
            'client.office_number AS investee_contact',
        ];

        $condition = ['rc.id' => $roi_id];

        $data = $this->model->getJoinedData(
            $tableName,
            $joins,
            $columns,
            $condition,
            'array'
        );

        if (empty($data)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'No ROI data found for given ID.'
            ]);
        }

        $investor_roi_value = $data[0]['investee_roi_value'] - $data[0]['agency_roi_value'];

        return $this->response->setJSON([
            'status' => true,
            'data' => $data,
            'roi_value' => $investor_roi_value
        ]);
    }
    public function delete_roi_data()
    {
        $init = $this->initRequestContext();
        $id = $this->request->getPost('id') ?? $this->request->getGet('id');

        if (!$id) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'ROI ID is required.'
            ]);
        }

        $tableName = 'tbl_roi_collections';
        $data = ['status' => 1];
        $conditions = ['id' => $id];

        $updateStatus = $this->model->updateRecord($tableName, $data, $conditions);

        if ($updateStatus) {
            return $this->response->setJSON([
                'status' => true,
                'message' => 'ROI record deleted successfully.',
                'roi_id' => $id
            ]);
        } else {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Failed to delete ROI record.'
            ]);
        }
    }
    public function project_view_data()
    {
        $init = $this->initRequestContext();
        $id = $this->request->getGet('id') ?? $this->request->getPost('id');

        if (!$id) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Project ID is required.'
            ]);
        }

        $mainTable = 'tbl_client_projects cp';

        $joins = [
            'tbl_ethicb_profile AS ep'         => 'ep.id = cp.customer_id',
            'tbl_investment'                   => 'tbl_investment.project_id = cp.id',
            'tbl_ethicb_profile AS investor'  => 'investor.id = tbl_investment.investor_id',
        ];

        $columns = [
            'cp.*',
            'ep.customer_name AS client_name',
            'ep.office_number AS client_number',
            'ep.email AS client_email',
            'ep.building_no AS client_building_no',
            'ep.street_name AS client_street',
            'ep.city AS client_city',
            'ep.district AS client_district',
            'ep.country AS client_country',
            'ep.pincode AS client_pincode',
            // Investment
            'tbl_investment.investment_date',
            'tbl_investment.amount',
            'tbl_investment.maturity_date AS investment_maturity_date',
            'tbl_investment.investor_id',
            // Investor
            'investor.customer_name AS investor_name',
            'investor.email AS investor_email',
            'investor.office_number AS investor_office',
            'investor.building_no AS investor_building_no',
            'investor.street_name AS investor_street',
            'investor.district AS investor_district',
            'investor.city AS investor_city',
            'investor.country AS investor_country',
            'investor.pincode AS investor_pincode',
            'investor.priority_level',
            'investor.id AS investor_id',
            'investor.customer_subtype AS investor_type',
        ];

        $conditions = [
            'cp.id'     => $id,
            'cp.status' => 0,
        ];

        $result = $this->model->getJoinedData($mainTable, $joins, $columns, $conditions);

        if (empty($result)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'No project found with the given ID.'
            ]);
        }

        $projects = $result[0];
        $investors = [];
        $investments = [];
        $seenInvestors = [];
        $seenInvestments = [];

        foreach ($result as $row) {
            if (!empty($row['investment_date'])) {
                $investmentKey = $row['investment_date'] . '|' . $row['investor_name'] . '|' . $row['project_name'] . '|' . $row['amount'];
                if (!isset($seenInvestments[$investmentKey])) {
                    $investments[] = [
                        'investment_date' => $row['investment_date'],
                        'investor_name'   => $row['investor_name'],
                        'project_name'    => $row['project_name'],
                        'amount'          => $row['amount'],
                        'maturity_date'   => $row['investment_maturity_date'],
                    ];
                    $seenInvestments[$investmentKey] = true;
                }
            }

            if (!empty($row['investor_id'])) {
                $investorKey = $row['investor_name'] . '|' . $row['investor_email'];
                if (!isset($seenInvestors[$investorKey])) {
                    $investors[] = [
                        'investor_name'        => $row['investor_name'],
                        'investor_email'       => $row['investor_email'],
                        'investor_office'      => $row['investor_office'],
                        'investor_id'          => $row['investor_id'],
                        'investor_building_no' => $row['investor_building_no'],
                        'investor_street'      => $row['investor_street'],
                        'investor_district'    => $row['investor_district'],
                        'investor_city'        => $row['investor_city'],
                        'investor_country'     => $row['investor_country'],
                        'investor_pincode'     => $row['investor_pincode'],
                        'priority_level'       => $row['priority_level'],
                        'investor_type'        => $row['investor_type'],
                    ];
                    $seenInvestors[$investorKey] = true;
                }
            }
          }

        return $this->response->setJSON([
            'status'      => true,
            'project'     => $projects,
            'investments' => $investments,
            'investors'   => $investors,
        ]);
    }

    public function updateInvestor()
    {
        $init = $this->initRequestContext();
        $request = $this->request;
        $investorId = $request->getPost('customer_id');
        $profileId = $request->getPost('profile_id');
        // 1️⃣ Update Profile
        $profileData = [
            'name' => $request->getPost('customer_name'),
        ];
        $this->model->update_Record('tbl_profile', $profileData, ['id' => $profileId]);
$dbError0 = $this->db->error();
        // 2️⃣ Update Account
        $accData = [
            'type' => 1,
            'subtype' => 2,
            'mop' => 1,
        ];
        $this->model->update_Record('tbl_account', $accData, ['profile_id' => $profileId]);
$dbError1 = $this->db->error();
        // 3️⃣ Update Investor Profile
        $investorData = [
            'reference_no' => $request->getPost('reference_number'),
            'customer_name' => $request->getPost('customer_name'),
            'email' => $request->getPost('email'),
            'customer_type' => 0,
            'dial_code' => $request->getPost('country_code'),
            'office_number' => $request->getPost('phone_number'),
            'building_no' => $request->getPost('building_no'),
            'street_name' => $request->getPost('street_name'),
            'district' => $request->getPost('district'),
            'dial_code' => 0,
            'city' => $request->getPost('city'),
            'country' => $request->getPost('country'),
            'pincode' => $request->getPost('pincode'),
            'priority_level' => $request->getPost('priority'),
            'customer_subtype' => $request->getPost('investor_type'),
            'assigned_account_manager' => $request->getPost('assigned_account_manager'),
            'description' => $request->getPost('description'),
            'added_by' => session()->get('user_id') ?? 1,
            'ip_address' => $request->getIPAddress(),
            'datetime' => date('Y-m-d H:i:s'),
            'status' => 0,
        ];
        $this->model->update_Record('tbl_ethicb_profile', $investorData, ['id' => $investorId]);
$dbError2 = $this->db->error();
        // 4️⃣ Update Bank Details
        $bankData = [
            'name' => $request->getPost('customer_name'),
            'branch_name' => $request->getPost('bank_name'),
            'acc_name' => $request->getPost('account_holder_name'),
            'acc_no' => $request->getPost('account_number'),
            'swift_no' => $request->getPost('ifsc_swift_code'),
            'type' => 2,
            'status' => 0,
        ];
        $this->model->update_Record('tbl_bankdetails', $bankData, ['profile_id' => $profileId]);
$dbError3 = $this->db->error();

        // 5️⃣ Update or Insert Contacts
        $names = (array) $request->getPost('contact_name');
        $designations = (array) $request->getPost('designation');
        $emails = (array) $request->getPost('contact_email');
        $mobiles = (array) $request->getPost('contact_mobile');
        $whatsapps = (array) $request->getPost('contact_whatsapp_no');
        $primaryIdx = (array) $request->getPost('key_status');
        $contact_ids = (array) $request->getPost('contact_id');

        foreach ($names as $i => $name) {
            if (empty($name)) continue;

            $contactData = [
                'customer_id' => $investorId,
                'name' => $name,
                'designation' => $designations[$i] ?? '',
                'email' => $emails[$i] ?? '',
                'contact_no' => $mobiles[$i] ?? '',
                'whatsapp_number' => $whatsapps[$i] ?? '',
                'is_primary' => $primaryIdx[$i] ?? 0,
                'status' => 0,
                'ip_address' => $request->getIPAddress(),
                'date_time' => date('Y-m-d H:i:s'),
            ];

            $contactId = $contact_ids[$i] ?? null;
            if (!empty($contactId)) {
                $this->model->update_Record('tbl_customer_contacts', $contactData, ['id' => $contactId]);
            } else {
                $this->model->insert_to_tb('tbl_customer_contacts', $contactData);
            }
        }

        // 6️⃣ Update or Insert Websites
        $website_links = (array) $request->getPost('website_url');
        $website_ids = (array) $request->getPost('website_id');
        $website_types = (array) $request->getPost('website_type');
        foreach ($website_links as $i => $link) {
            $link = trim($link);
            if (empty($link)) continue; // Skip empty URLs
            $websiteData = [
                'customer_id' => $investorId,
                'website_url' => $link,
                'website_type' => $website_types[$i] ?? '',
                'status' => 0,
                'ip_address' => $request->getIPAddress(),
                'datetime' => date('Y-m-d H:i:s'),
            ];
            $websiteId = $website_ids[$i] ?? null;
            if (!empty($websiteId)) {
                // Update existing record
                $this->model->update_Record('tbl_website', $websiteData, ['id' => $websiteId]);
            } else {
                // Insert new record
                $this->model->insert_to_tb('tbl_website', $websiteData);
            }
        }



        // 7️⃣ Update or Insert Documents (with file upload)



        $docTypes = (array) $request->getPost('id_proof_type');
        $documents = $request->getFileMultiple('id_proof_document');
        $document_ids = (array) $request->getPost('document_id'); // existing document IDs, if any

        if (is_array($documents)) {
            foreach ($documents as $i => $file) {
                $docType = $docTypes[$i] ?? 0;
                $documentId = $document_ids[$i] ?? null;

                $newName = null;

                // If file is uploaded and valid
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move('uploads/documents/', $newName);
                }

                // Skip if nothing to update (no file, no existing ID)
                if (empty($documentId) && empty($newName)) {
                    continue;
                }

                // Prepare data to insert/update
                $docData = [
                    'customer_id' => $investorId,
                    'proof_type' => $docType,
                    'added_by' => session()->get('user_id') ?? 1,
                    'ip_address' => $request->getIPAddress(),
                    'datetime' => date('Y-m-d H:i:s'),
                    'status' => 0,
                ];

                // Add new filename if uploaded
                if ($newName) {
                    $docData['document'] = $newName;
                }

                if (!empty($documentId)) {
                    // 🔄 UPDATE case

                    if ($newName) {
                        // 🧹 Delete old file before updating DB
                        $oldDoc = $this->model->get_specific_columns('tbl_documents', ['document'], ['id' => $documentId]);
                        if ($oldDoc && !empty($oldDoc[0]['document'])) {
                            $oldFilePath = FCPATH . 'uploads/documents/' . $oldDoc[0]['document'];
                            if (file_exists($oldFilePath)) {
                                unlink($oldFilePath);
                            }
                        }
                    }

                    // Update DB
                    $this->model->update_Record('tbl_documents', $docData, ['id' => $documentId]);
                } else {
                    // ➕ INSERT case — only insert if new file was uploaded
                    if (!empty($newName)) {
                        $this->model->insert_to_tb('tbl_documents', $docData);
                    }
                }
            }
        }

        // ✅ Return success response
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Investor data updated successfully. ' . ($dbError0['message'] ?? ''). ($dbError1['message'] ?? ''). ($dbError2['message'] ?? ''). ($dbError3['message'] ?? '')
        ]);
    }
   
   public function document_delete()
    {
        $init = $this->initRequestContext();
        $request = $this->request;
        $data = json_decode($request->getBody(), true);
        $documentId = $data['document_id'] ?? null;

        if (!$documentId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document ID is required.'
            ]);
        }

        // Set status = 1 instead of deleting
        $updated = $this->model->updateRecord('tbl_documents', ['status' => 1], ['id' => $documentId]);

        return $this->response->setJSON([
            'success' => $updated,
            'message' => $updated ? 'Document removed.' : 'Failed to remove document.'
        ]);
    }
    public function contact_delete()
    {
        $init = $this->initRequestContext();
        $request = $this->request;
        $data = json_decode($request->getBody(), true);
        $contactId = $data['contact_id'];

        if (!$contactId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Contact ID is required.'
            ]);
        }

        // Set status = 1 instead of deleting
        $updated = $this->model->updateRecord('tbl_customer_contacts', ['status' => 1], ['id' => $contactId]);

        return $this->response->setJSON([
            'success' => $updated,
            'message' => $updated ? 'Contact removed.' : 'Failed to remove contact.'
        ]);
    }
    public function website_delete()
    {
        $init = $this->initRequestContext();
        $request = $this->request;
        $data = json_decode($request->getBody(), true);
        $webId = $data['web_id'];

        if (!$webId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Website ID is required.'
            ]);
        }

        // Set status = 1 instead of deleting
        $updated = $this->model->updateRecord('tbl_website', ['status' => 1], ['id' => $webId]);

        return $this->response->setJSON([
            'success' => $updated,
            'message' => $updated ? 'Website removed.' : 'Failed to remove Website.'
        ]);
    }

 /*    public function investeeformsubmit()
    {
        $init = $this->initRequestContext();
        $request = $this->request;

        // Step 1: Generate next reference number
        $lastRef = $this->model->getMaxFieldValue('tbl_ethicb_profile', 'reference_no', 'CLNT');
        $nextNum = $lastRef ? ((int)substr($lastRef, 4)) + 1 : 1;
        $referenceNo = 'CLNT' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

        // Step 2: Insert profile
        $profileId = $this->model->insert_to_tb('tbl_profile', [
            'name' => $request->getPost('company_name'),
			'parent_profile_id' => 0,
            'branch_id' => 1,
            'type' => 0,
            'profile_type' => 0,
        ]);
		
	
        if (!$profileId) {
            return $this->failResponse('Failed to insert profile');
        }

        // Step 3: Insert account
        $accId = $this->model->insert_to_tb('tbl_account', [
            'name' => $request->getPost('company_name'),
            'profile_id' => $profileId,
			'related_acc_id' => 0,
             'company_id' => 1,
             'branch_id' => 1,
             'branch_profile_id' => 0,
             'acc_code' => '',
             'description' => '',
             'subintype' => 0,
             'acc_type' => 0,
             'category' => 0,
             'opening_balance' => 0,
             'ob_type' => 0,
             
             'ob_debit' => 0,
             'ob_credit' => 0,
             'ob_debit_paid' => 0,
             'ob_credit_paid' => 0,
             'credit_limit' => 0,
             'status' => 0,
            'type' => 1,
            'subtype' => 2,
            'mop' => 1,
        ]);
		
		
	
        if (!$accId) {
            return $this->failResponse('Failed to insert account');
        }

        // Step 4: Insert investee
        $investeeId = $this->model->insert_to_tb('tbl_ethicb_profile', [
            'profile_id'       => $profileId,
            'customer_name'    => $request->getPost('company_name'),
            'customer_type'    => 1,
            'reference_no'     => $referenceNo,
            'registration_no'  => $request->getPost('registration_number'),
            'office_number'    => $request->getPost('officeNumber'),
            'email'            => $request->getPost('email'),
            'building_no'      => $request->getPost('building_no'),
            'street_name'      => $request->getPost('street_name'),
            'district'         => $request->getPost('district'),
            'city'             => $request->getPost('city'),
            'country'          => $request->getPost('country'),
            'pincode'          => $request->getPost('pincode'),
            'customer_subtype' => $request->getPost('investee_type'),
            'industry_id'      => $request->getPost('industryType'),
            'business_id'      => $request->getPost('businessType'),
            'description'      => $request->getPost('description'),
            'status'           => 0,
            'added_by'         => session()->get('user_id') ?? 1,
            'ip_address'       => $request->getIPAddress(),
            'datetime'         => date('Y-m-d H:i:s'),
        ]);
		
		
			
        if (!$investeeId) {
            return $this->failResponse('Failed to insert investee profile');
        }

        // Step 5: Contacts
        $names = $request->getPost('contact_name');
        $designs = $request->getPost('designation');
        $emails = $request->getPost('contact_email');
        $phones = $request->getPost('contact_mobile');
        $whatsapps = $request->getPost('contact_whatsapp_no');
        $primaryIdx = $request->getPost('primary_contact');

        if (is_array($names)) {
            foreach ($names as $i => $name) {
                if (empty($name)) continue;

                $contactInserted = $this->model->insert_to_tb('tbl_customer_contacts', [
                    'customer_id' => $investeeId,
                    'name'        => $name,
                    'designation' => $designs[$i] ?? '',
                    'email'       => $emails[$i] ?? '',
                    'contact_no'  => $phones[$i] ?? '',
                    'whatsapp_number' => $whatsapps[$i] ?? '',
                    'is_primary'  => ((string)$i === (string)$primaryIdx) ? 1 : 0,
                    'status'      => 1,
                    'added_by'    => session()->get('user_id') ?? 1,
                    'ip_address'  => $request->getIPAddress(),
                    'date_time'   => date('Y-m-d H:i:s'),
                ]);
				
				

                if (!$contactInserted) {
                    return $this->failResponse("Failed to insert contact at index $i");
                }
            }
        }

        // Step 6: Bank details
        $bankInserted = $this->model->insert_to_tb('tbl_bankdetails', [
            'profile_id'  => $profileId,
            'name'        => $request->getPost('company_name'),
            'branch_name' => $request->getPost('bank_name'),
            'acc_name'    => $request->getPost('account_holder_name'),
            'acc_no'      => $request->getPost('account_number'),
            'swift_no'    => $request->getPost('ifsc_swift_code'),
            'type'        => 2,
            'status'      => 0,
			'commercial_regno' => '',
            'iban_no' => '',
            'reference_code' => '',
        ]);
        if (!$bankInserted) {
            return $this->failResponse("Failed to insert bank details");
        }

        // Step 7: Websites
        $websiteTypes = $request->getPost('website_type');
        $websiteUrls = $request->getPost('website_url');
        if (is_array($websiteUrls)) {
            foreach ($websiteUrls as $i => $url) {
                if (empty($url)) continue;

                $websiteInserted = $this->model->insert_to_tb('tbl_website', [
                    'customer_id'  => $investeeId,
                    'website_type' => $websiteTypes[$i] ?? '',
                    'website_url'  => $url,
                    'added_by'     => session()->get('user_id') ?? 1,
                    'ip_address'   => $request->getIPAddress(),
                    'datetime'     => date('Y-m-d H:i:s'),
                ]);

                if (!$websiteInserted) {
                    return $this->failResponse("Failed to insert website at index $i");
                }
            }
        }

        // Step 8: Documents - Using same logic as addInvestor
        $docTypes = $request->getPost('doc_type');
        $documents = $request->getFileMultiple('document');

        if (is_array($documents)) {
            foreach ($documents as $i => $file) {
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move('uploads/documents/', $newName);

                    $docInserted = $this->model->insert_to_tb('tbl_documents', [
                        'customer_id' => $investeeId,
                        'doc_type'    => $docTypes[$i] ?? 3,
                        'document'    => $newName,
                        'added_by'    => session()->get('user_id') ?? 1,
                        'ip_address'  => $request->getIPAddress(),
                        'datetime'    => date('Y-m-d H:i:s'),
                        'status'      => 0,
                    ]);

                    if (!$docInserted) {
                        return $this->failResponse("Failed to insert document at index $i");
                    }
                }
            }
        }

        // Final success response
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Investee added successfully.',
            'reference_no' => $referenceNo,
            'investee_id' => $investeeId
            'dbError2' => $dbError2
        ]);
    }
 */
 
/*  
 public function investeeformsubmit()
    {
        $init = $this->initRequestContext();
        $request = $this->request;

        // Step 1: Generate next reference number
        $lastRef = $this->model->getMaxFieldValue('tbl_ethicb_profile', 'reference_no', 'CLNT');
        $nextNum = $lastRef ? ((int)substr($lastRef, 4)) + 1 : 1;
        $referenceNo = 'CLNT' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

        // Step 2: Insert profile
        $profileId = $this->model->insert_to_tb('tbl_profile', [
            'name' => $request->getPost('company_name'),
			'parent_profile_id' => 0,
            'branch_id' => 1,
            'type' => 0,
            'profile_type' => 0,
        ]);
		
	
        if (!$profileId) {
            return $this->failResponse('Failed to insert profile');
        }

        // Step 3: Insert account
        $accId = $this->model->insert_to_tb('tbl_account', [
            'name' => $request->getPost('company_name'),
            'profile_id' => $profileId,
			'related_acc_id' => 0,
             'company_id' => 1,
             'branch_id' => 1,
             'branch_profile_id' => 0,
             'acc_code' => '',
             'description' => '',
             'subintype' => 0,
             'acc_type' => 0,
             'category' => 0,
             'opening_balance' => 0,
             'ob_type' => 0,
             
             'ob_debit' => 0,
             'ob_credit' => 0,
             'ob_debit_paid' => 0,
             'ob_credit_paid' => 0,
             'credit_limit' => 0,
             'status' => 0,
            'type' => 1,
            'subtype' => 2,
            'mop' => 1,
        ]);
		
		
	
        if (!$accId) {
            return $this->failResponse('Failed to insert account');
        }

        // Step 4: Insert investee
        $investeeId = $this->model->insert_to_tb('tbl_ethicb_profile', [
            'profile_id'       => $profileId,
            'customer_name'    => $request->getPost('company_name'),
            'customer_type'    => 1,
            'reference_no'     => $referenceNo,
            'registration_no'  => $request->getPost('registration_number'),
            'office_number'    => $request->getPost('officeNumber'),
            'email'            => $request->getPost('email'),
            'building_no'      => $request->getPost('building_no'),
            'street_name'      => $request->getPost('street_name'),
            'district'         => $request->getPost('district'),
            'city'             => $request->getPost('city'),
            'country'          => $request->getPost('country'),
            'pincode'          => $request->getPost('pincode'),
            'customer_subtype' => $request->getPost('investee_type'),
            'industry_id'      => $request->getPost('industryType'),
            'business_id'      => $request->getPost('businessType'),
            'description'      => $request->getPost('description'),
            'status'           => 0,
            'added_by'         => session()->get('user_id') ?? 1,
            'ip_address'       => $request->getIPAddress(),
            'datetime'         => date('Y-m-d H:i:s'),
        ]);
		
		
			
        if (!$investeeId) {
            return $this->failResponse('Failed to insert investee profile');
        }

        // Step 5: Contacts
        $names = $request->getPost('contact_name');
        $designs = $request->getPost('designation');
        $emails = $request->getPost('contact_email');
        $phones = $request->getPost('contact_mobile');
        $whatsapps = $request->getPost('contact_whatsapp_no');
        $primaryIdx = $request->getPost('primary_contact');

        if (is_array($names)) {
            foreach ($names as $i => $name) {
                if (empty($name)) continue;

                $contactInserted = $this->model->insert_to_tb('tbl_customer_contacts', [
                    'customer_id' => $investeeId,
                    'name'        => $name,
                    'designation' => $designs[$i] ?? '',
                    'email'       => $emails[$i] ?? '',
                    'contact_no'  => $phones[$i] ?? '',
                    'whatsapp_number' => $whatsapps[$i] ?? '',
                    'is_primary'  => ((string)$i === (string)$primaryIdx) ? 1 : 0,
                    'status'      => 1,
                    'added_by'    => session()->get('user_id') ?? 1,
                    'ip_address'  => $request->getIPAddress(),
                    'date_time'   => date('Y-m-d H:i:s'),
                ]);
				
				

                if (!$contactInserted) {
                    return $this->failResponse("Failed to insert contact at index $i");
                }
            }
        }

        // Step 6: Bank details
        $bankInserted = $this->model->insert_to_tb('tbl_bankdetails', [
            'profile_id'  => $profileId,
            'name'        => $request->getPost('company_name'),
            'branch_name' => $request->getPost('bank_name'),
            'acc_name'    => $request->getPost('account_holder_name'),
            'acc_no'      => $request->getPost('account_number'),
            'swift_no'    => $request->getPost('ifsc_swift_code'),
            'type'        => 2,
            'status'      => 0,
			'commercial_regno' => '',
            'iban_no' => '',
            'reference_code' => '',
        ]);
        if (!$bankInserted) {
            return $this->failResponse("Failed to insert bank details");
        }

        // Step 7: Websites
        $websiteTypes = $request->getPost('website_type');
        $websiteUrls = $request->getPost('website_url');
        if (is_array($websiteUrls)) {
            foreach ($websiteUrls as $i => $url) {
                if (empty($url)) continue;

                $websiteInserted = $this->model->insert_to_tb('tbl_website', [
                    'customer_id'  => $investeeId,
                    'website_type' => $websiteTypes[$i] ?? '',
                    'website_url'  => $url,
                    'added_by'     => session()->get('user_id') ?? 1,
                    'ip_address'   => $request->getIPAddress(),
                    'datetime'     => date('Y-m-d H:i:s'),
                ]);

                if (!$websiteInserted) {
                    return $this->failResponse("Failed to insert website at index $i");
                }
            }
        }

        // Step 8: Documents - Using same logic as addInvestor
        $docTypes = $request->getPost('doc_type');
        $documents = $request->getFileMultiple('document');

        if (is_array($documents)) {
            foreach ($documents as $i => $file) {
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move('uploads/documents/', $newName);

                    $docInserted = $this->model->insert_to_tb('tbl_documents', [
                        'customer_id' => $investeeId,
                        'doc_type'    => $docTypes[$i] ?? 3,
                        'document'    => $newName,
                        'added_by'    => session()->get('user_id') ?? 1,
                        'ip_address'  => $request->getIPAddress(),
                        'datetime'    => date('Y-m-d H:i:s'),
                        'status'      => 0,
                    ]);

                    if (!$docInserted) {
                        return $this->failResponse("Failed to insert document at index $i");
                    }
                }
            }
        }

        // Final success response
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Investee added successfully.',
            'reference_no' => $referenceNo,
            'investee_id' => $investeeId
            
        ]);
    }
  
 */
 
 
 
 
public function investeeformsubmit()
{
    $init = $this->initRequestContext();
    $request = $this->request;

    // Helper for early return on failure (with DB error)
    $fail = function ($message) {
        $dbError = $this->model->db->error(); // ['code' => ..., 'message' => ...]
        return $this->response->setStatusCode(400)->setJSON([
            'success' => false,
            'message' => $message,
            'db_error' => $dbError['message'] ?? 'Unknown error'
        ]);
    };

    // Step 1: Generate next reference number
    $lastRef = $this->model->getMaxFieldValue('tbl_ethicb_profile', 'reference_no', 'CLNT');
    $nextNum = $lastRef ? ((int)substr($lastRef, 4)) + 1 : 1;
    $referenceNo = 'CLNT' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

    // Step 2: Insert profile
    $profileId = $this->model->insert_to_tb('tbl_profile', [
        'name'              => $request->getPost('company_name'),
        'parent_profile_id' => 0,
        'branch_id'         => 1,
        'type'              => 0,
        'profile_type'      => 0,
    ]);
    if (!$profileId) return $fail('Failed to insert profile record.');

    // Step 3: Insert account
    $accId = $this->model->insert_to_tb('tbl_account', [
        'name'              => $request->getPost('company_name'),
        'profile_id'        => $profileId,
        'related_acc_id'    => 0,
        'company_id'        => 1,
        'branch_id'         => 1,
        'branch_profile_id' => 0,
        'acc_code'          => '',
        'description'       => '',
        'subintype'         => 0,
        'acc_type'          => 0,
        'category'          => 0,
        'opening_balance'   => 0,
        'ob_type'           => 0,
        'ob_debit'          => 0,
        'ob_credit'         => 0,
        'ob_debit_paid'     => 0,
        'ob_credit_paid'    => 0,
        'credit_limit'      => 0,
        'status'            => 0,
        'type'              => 1,
        'subtype'           => 2,
        'mop'               => 1,
    ]);
    if (!$accId) return $fail('Failed to insert account record.');

    // Step 4: Insert investee
    $investeeId = $this->model->insert_to_tb('tbl_ethicb_profile', [
        'profile_id'       => $profileId,
        'customer_name'    => $request->getPost('company_name'),
        'customer_type'    => 1,
        'reference_no'     => $referenceNo,
        'registration_no'  => $request->getPost('registration_number'),
        'office_number'    => $request->getPost('officeNumber'),
        'email'            => $request->getPost('email'),
        'building_no'      => $request->getPost('building_no'),
        'street_name'      => $request->getPost('street_name'),
        'district'         => $request->getPost('district'),
        'city'             => $request->getPost('city'),
        'country'          => $request->getPost('country'),
        'pincode'          => $request->getPost('pincode'),
        'customer_subtype' => $request->getPost('investee_type'),
        'industry_id'      => $request->getPost('industryType'),
        'business_id'      => $request->getPost('businessType'),
        'description'      => $request->getPost('description'),
        'status'           => 0,
        'added_by'         => session()->get('user_id') ?? 1,
        'ip_address'       => $request->getIPAddress(),
        'datetime'         => date('Y-m-d H:i:s'),
        'dial_code'        =>$request->getPost('countryCode'),
        'website_id'       =>0,
        'bank_id'          =>0,
        'priority_level'   =>0,
        'assigned_account_manager'=>'',
        'document_id'    =>0,
    ]);
    if (!$investeeId) return $fail('Failed to insert investee record.');

    // Step 5: Contacts
    $names      = (array) $request->getPost('contact_name');
    $designs    = (array) $request->getPost('designation');
    $emails     = (array) $request->getPost('contact_email');
    $phones     = (array) $request->getPost('contact_mobile');
    $whatsapps  = (array) $request->getPost('contact_whatsapp_no');
    $primaryIdx = $request->getPost('primary_contact');

    foreach ($names as $i => $name) {
        if (empty($name)) continue;

        $contactInserted = $this->model->insert_to_tb('tbl_customer_contacts', [
            'customer_id'     => $investeeId,
            'name'            => $name,
            'designation'     => $designs[$i] ?? '',
            'email'           => $emails[$i] ?? '',
            'contact_no'      => $phones[$i] ?? '',
            'whatsapp_number' => $whatsapps[$i] ?? '',
            'is_primary'      => ((string)$i === (string)$primaryIdx) ? 1 : 0,
            'status'          => 1,
            'added_by'        => session()->get('user_id') ?? 1,
            'ip_address'      => $request->getIPAddress(),
            'date_time'       => date('Y-m-d H:i:s'),
        ]);
        if (!$contactInserted) return $fail("Failed to insert contact at index $i.");
    }

    // Step 6: Bank details
    $bankInserted = $this->model->insert_to_tb('tbl_bankdetails', [
        'profile_id'        => $profileId,
        'name'              => $request->getPost('company_name'),
        'branch_name'       => $request->getPost('bank_name'),
        'acc_name'          => $request->getPost('account_holder_name'),
        'acc_no'            => $request->getPost('account_number'),
        'swift_no'          => $request->getPost('ifsc_swift_code'),
        'type'              => 2,
        'status'            => 0,
        'commercial_regno'  => '',
        'iban_no'           => '',
        'reference_code'    => '',
    ]);
    if (!$bankInserted) return $fail('Failed to insert bank details.');

    // Step 7: Websites
    $websiteTypes = (array) $request->getPost('website_type');
    $websiteUrls  = (array) $request->getPost('website_url');
    foreach ($websiteUrls as $i => $url) {
        if (empty($url)) continue;

        $websiteInserted = $this->model->insert_to_tb('tbl_website', [
            'customer_id'  => $investeeId,
            'website_type' => $websiteTypes[$i] ?? '',
            'website_url'  => $url,
            'added_by'     => session()->get('user_id') ?? 1,
            'ip_address'   => $request->getIPAddress(),
            'datetime'     => date('Y-m-d H:i:s'),
        ]);
        if (!$websiteInserted) return $fail("Failed to insert website at index $i.");
    }

    // Step 8: Documents (upload logic remains commented out)
    // ...

    // Final success response
    return $this->response->setJSON([
        'success'       => true,
        'message'       => 'Investee added successfully.',
        'reference_no'  => $referenceNo,
        'investee_id'   => $investeeId
    ]);
}
   public function investee_view_api()
    {
       $init = $this->initRequestContext();
    if ($init instanceof \CodeIgniter\HTTP\ResponseInterface) {
        return $init; // return unauthorized response
    }
        $id = $this->request->getGet('id');
        log_message('debug', 'Investeeview ID: ' . print_r($id, true));
        
        if (!$id) {
            return $this->fail('Missing investee ID.', 400);
        }

        $joins = [
            'tbl_business_type' => 'tbl_business_type.id = tbl_ethicb_profile.business_id',
            'tbl_industry_type' => 'tbl_industry_type.id = tbl_ethicb_profile.industry_id',
            'tbl_customer_contacts' => 'tbl_customer_contacts.customer_id = tbl_ethicb_profile.id',
            'tbl_client_projects' => 'tbl_client_projects.customer_id = tbl_ethicb_profile.id',
            'tbl_investment' => 'tbl_investment.project_id = tbl_client_projects.id',
            'tbl_ethicb_profile AS investor' => 'investor.id = tbl_investment.investor_id',
            'tbl_countries c' => 'tbl_ethicb_profile.country = c.id',
            'tbl_website' => 'tbl_website.customer_id = tbl_ethicb_profile.id',
        ];

        $columns = [
            'tbl_ethicb_profile.*',
            'tbl_business_type.business_name',
            'tbl_industry_type.industry_type',
            'tbl_customer_contacts.name',
            'tbl_customer_contacts.designation',
            'tbl_customer_contacts.email AS contact_email',
            'tbl_customer_contacts.contact_no',
            'tbl_client_projects.project_name',
            'tbl_client_projects.project_description',
            'tbl_client_projects.start_date',
            'tbl_client_projects.maturity_date',
            'tbl_client_projects.roi_type',
            'tbl_client_projects.roi_frequency',
            'tbl_client_projects.investee_roi_value',
            'tbl_client_projects.agency_roi_value',
            'tbl_client_projects.investment_term',
            'tbl_client_projects.payout_method',
            'tbl_client_projects.doc_id',
            'tbl_client_projects.doc_id2',
            'tbl_investment.investment_date',
            'tbl_investment.amount',
            'tbl_investment.maturity_date AS investment_maturity_date',
            'investor.customer_name AS investor_name',
            'c.name AS country_name',
            'tbl_website.website_type',
            'tbl_website.website_url',
            'tbl_investment.id as inv_id',

        ];

        $conditions = [
            'tbl_ethicb_profile.id' => $id,
            'tbl_ethicb_profile.status' => 0
        ];

        $result = $this->model->getJoinedData('tbl_ethicb_profile', $joins, $columns, $conditions);

        if (empty($result)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Investee not found.'
            ])->setStatusCode(404);
        }

        $investee = $result[0];
        $contacts = [];
        $projects = [];
        $investments = [];
        $websites = [];
        $documents = []; 
        $seenContacts = [];
        $seenProjects = [];
        $seenInvestments = [];
        $seenWebsites = [];
        $seenDocuments = [];

        foreach ($result as $row) {
            // Contacts
            if (!is_null($row['name']) && !is_null($row['contact_email']) && !is_null($row['contact_no'])) {
                $key = $row['name'] . '|' . $row['contact_email'] . '|' . $row['contact_no'];
                if (!isset($seenContacts[$key])) {
                    $contacts[] = [
                        'name' => $row['name'],
                        'designation' => $row['designation'],
                        'email' => $row['contact_email'],
                        'contact_no' => $row['contact_no']
                    ];
                    $seenContacts[$key] = true;
                }
            }

            // Projects
            if (!is_null($row['project_name']) && !is_null($row['project_description'])) {
                $key = $row['project_name'] . '|' . $row['start_date'];
                if (!isset($seenProjects[$key])) {
                    $projects[] = [
                        'project_name' => $row['project_name'],
                        'project_description' => $row['project_description'],
                        'start_date' => $row['start_date'],
                        'maturity_date' => $row['maturity_date'],
                        'roi_type' => $row['roi_type'],
                        'roi_frequency' => $row['roi_frequency'],
                        'investee_roi_value' => $row['investee_roi_value'],
                        'agency_roi_value' => $row['agency_roi_value'],
                        'investment_term' => $row['investment_term'],
                        'payout_method' => $row['payout_method'],
                        'doc_id' => $row['doc_id'],
                        'doc_id2' => $row['doc_id2']
                    ];
                    $seenProjects[$key] = true;
                }
            }

            // Investments
            if (!empty($row['investment_date']) && !empty($row['investor_name'])) {
                $key = $row['investment_date'] . '|' . $row['investor_name'] . '|' . $row['project_name'] . '|' . $row['amount'];
                if (!isset($seenInvestments[$key])) {
                    $investments[] = [
                        'investment_date' => $row['investment_date'],
                        'investor_name' => $row['investor_name'],
                        'project_name' => $row['project_name'],
                        'amount' => $row['amount'],
                        'maturity_date' => $row['investment_maturity_date']
                    ];
                    $seenInvestments[$key] = true;
                }
            }

            // Websites
            if (isset($row['website_type']) && !empty($row['website_url'])) {
                $websiteKey = $row['website_type'] . '|' . $row['website_url'];
                if (!isset($seenWebsites[$websiteKey])) {
                    $websites[] = [
                        'website_type' => $row['website_type'],
                        'website_url' => $row['website_url']
                    ];
                    $seenWebsites[$websiteKey] = true;
                }
            }
        }
        // ✅ Only after the loop
        if (empty($websites)) {
            $websites = null;
        }
//         // ✅ Get documents
//         $docKey = $investee['id'] . '|' . $investee['customer_name'];
// if (!isset($seenDocuments[$docKey])) {
//     $docResults = $this->model->get_specific_columns(
//         'tbl_documents',
//         ['doc_type', 'image'],
//         ['profile_id' => $investee['id'], 'status' => 0]
//     );

//     foreach ($docResults as $doc) {
//         $documents[] = [
//             'type'  => $doc['doc_type'],
//             'image' => $doc['image']
//         ];
//     }

//     $seenDocuments[$docKey] = true;
// }
        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'investee' => $investee,
                'contacts' => $contacts ?: null,
                'projects' => $projects ?: null,
                'investments' => $investments ?: null,
                'websites' => $websites ?: null,
                'documents' => $documents ?: null
            ]
        ]);
    }



    public function investeeedit()
    {
        $init = $this->initRequestContext();
        $id = $this->request->getGet('id');

        // Generate next reference number
        $lastRef = $this->model->getMaxFieldValue('tbl_ethicb_profile', 'reference_no', 'CLNT');
        if ($lastRef) {
            $lastNum = (int)substr($lastRef, 4);
            $nextRef = 'CLNT' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nextRef = 'CLNT001';
        }

        // Define main table alias
        $mainTable = 'tbl_ethicb_profile ep';

        // Columns to select
        $columns = [
            'ep.*',
            'bt.business_name',
            'it.industry_type',
            'bank.branch_name',
            'bank.acc_no',
            'bank.acc_name',
            'bank.swift_no',
            'c.name as country_name',
            'contact.name as contact_name',
            'contact.designation as des',
            'contact.email as cemail',
            'contact.contact_no as contact_number',
            'contact.whatsapp_number as wapp_no'
        ];

        // Joins for main profile data
        // Joins for main profile data
        $joins = [
            'tbl_business_type bt'   => 'bt.id = ep.business_id',
            'tbl_industry_type it'   => 'it.id = ep.industry_id',
            'tbl_countries c'        => 'ep.country = c.id',
            'tbl_bankdetails bank'   => 'bank.profile_id = ep.profile_id',
            'tbl_customer_contacts contact' => 'contact.customer_id = ep.id', // fixed alias
        ];


        // Conditions
        $conditions = ['ep.id' => $id, 'ep.status' => 0];

        // Fetch main investee details with joins
        $result = $this->model->getJoinedData($mainTable, $joins, $columns, $conditions, 'array');

        if (empty($result)) {
            return $this->response->setJSON(['status' => false, 'message' => 'Investee not found'])->setStatusCode(404);
        }

        // Fetch related contacts, websites, and documents separately
            $contacts = $this->model->get_specific_columns(
                'tbl_customer_contacts',
                ['id', 'name', 'designation', 'email', 'contact_no', 'whatsapp_number'],
                ['customer_id' => $id, 'status' => 0]
            );
        $websites = $this->model->get_specific_columns(
            'tbl_website',
            ['id as web_id', 'website_type', 'website_url'], // columns
            ['customer_id' => $id, 'status' => 0] // where conditions
        );

       // $documents = $this->model->get_specific_columns('tbl_documents', ['id as doc_id', 'doc_type', 'document'], ['customer_id' => $id, 'status' => 0]);

        // Fetch industries and business types for dropdowns/selections
        $industries = $this->model->get_specific_columns('tbl_industry_type', ['id', 'industry_type'], ['status' => 0]);
        $businessTypes = $this->model->get_specific_columns('tbl_business_type', ['id', 'business_name'], ['status' => 0]);

        // Build response
        return $this->response->setJSON([
            'status' => true,
            'reference_no' => $nextRef,
            'investeeDetails' => $result[0],  // single record
            'contacts' => $contacts,
            'websites' => $websites,
           // 'documents' => $documents,
            'industries' => $industries,
            'businessTypes' => $businessTypes,
        ]);
    }
    
    
    
    public function deleteDocument()
    {
        $init = $this->initRequestContext();
        $request = $this->request;
        $data = json_decode($request->getBody(), true);

        if (!empty($data['document_id'])) {
            $id = $data['document_id'];
            $table = 'tbl_documents';
        } elseif (!empty($data['website_id'])) {
            $id = $data['website_id'];
            $table = 'tbl_website';
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document ID or Website ID is required.'
            ]);
        }

        // Update status = 1 instead of deleting
        $updated = $this->model->updateRecord($table, ['status' => 1], ['id' => $id]);

        return $this->response->setJSON([
            'success' => $updated,
            'message' => $updated ? ucfirst(rtrim($table, 's')) . ' removed.' : 'Failed to remove ' . rtrim($table, 's') . '.'
        ]);
    }
    public function updateInvesteeFormSubmit()
    {
        $init = $this->initRequestContext();
        helper(['form']);
        $request = $this->request;

        $investeeId = $request->getPost('investee_id');
        $profileId = $request->getPost('profile_id');
        // Step 1: Update tbl_profile
        if (!empty($profileId)) {
            $this->model->updateRecord('tbl_profile', [
                'name' => $request->getPost('company_name'),
            ], ['id' => $profileId]);
        }

        // Step 2: Update tbl_ethicb_profile
        if (!empty($investeeId)) {
            $investeeData = [
                'customer_name'    => $request->getPost('company_name'),
                'registration_no'  => $request->getPost('registration_number'),
                'dial_code'        => $request->getPost('countryCode'),
                'office_number'    => $request->getPost('officeNumber'),
                'email'            => $request->getPost('email'),
                'building_no'      => $request->getPost('building_no'),
                'street_name'      => $request->getPost('street_name'),
                'district'         => $request->getPost('district'),
                'city'             => $request->getPost('city'),
                'country'          => $request->getPost('country'),
                'pincode'          => $request->getPost('pincode'),
                'customer_subtype' => $request->getPost('investee_type'),
                'industry_id'      => $request->getPost('industryType'),
                'business_id'      => $request->getPost('businessType'),
                'description'      => $request->getPost('description'),
                'ip_address'       => $request->getIPAddress(),
                'datetime'         => date('Y-m-d H:i:s'),
            ];
            $result =  $this->model->updateRecord('tbl_ethicb_profile', $investeeData, ['id' => $investeeId]);
			
			$dbError1 = $this->db->error();
        }

        // Step 3: Update/Insert contacts
        $names      = $request->getPost('contact_name');
        $designs    = $request->getPost('contact_designation');
        $emails     = $request->getPost('contact_email');
        $phones     = $request->getPost('contact_no');
        $whatsapps  = $request->getPost('whatsapp_number');
        $primaryIdx = $request->getPost('primary_contact');

        if (is_array($names)) {
            foreach ($names as $i => $name) {
                if (empty($name)) continue;

                $contactData = [
                    'customer_id'     => $investeeId,
                    'name'            => $name,
                    'designation'     => $designs[$i] ?? '',
                    'email'           => $emails[$i] ?? '',
                    'contact_no'      => $phones[$i] ?? '',
                    'whatsapp_number' => $whatsapps[$i] ?? '',
                    'is_primary'      => ((string)$i === (string)$primaryIdx) ? 1 : 0,
                    'status'          => 1,
                    'added_by'        => session()->get('user_id') ?? 1,
                    'ip_address'      => $request->getIPAddress(),
                    'date_time'       => date('Y-m-d H:i:s'),
                ];

                $existingContact = $this->model->get_specific_columns('tbl_customer_contacts', ['id'], [
                    'customer_id' => $investeeId,
                    'name'        => $name
                ]);

                if (!empty($existingContact)) {
                    $this->model->updateRecord('tbl_customer_contacts', $contactData, ['id' => $existingContact[0]['id']]);
                } else {
                    $this->model->insert_to_tb('tbl_customer_contacts', $contactData);
                }
            }
        }

        // Step 4: Update or Insert bank details
        $companyName = $request->getPost('company_name');
        $bankName    = $request->getPost('bank_name');
        $accName     = $request->getPost('account_holder_name');
        $accNo       = $request->getPost('account_number');
        $swiftNo     = $request->getPost('ifsc_swift_code');

        if (!empty($profileId) && !empty($companyName) && !empty($bankName) && !empty($accName) && !empty($accNo)) {
            $bankData = [
                'profile_id'   => $profileId,
                'name'         => $companyName,
                'branch_name'  => $bankName,
                'acc_name'     => $accName,
                'acc_no'       => $accNo,
                'swift_no'     => $swiftNo,
                'type'         => 2,
                'status'       => 0,
            ];

            $existingBank = $this->model->get_specific_columns('tbl_bankdetails', ['id'], [
                'profile_id' => $profileId,
                'type'       => 2,
            ]);

            if (!empty($existingBank)) {
                $this->model->updateRecord('tbl_bankdetails', $bankData, ['id' => $existingBank[0]['id']]);
				
				$dbError2 = $this->db->error();
            } else {
                $this->model->insert_to_tb('tbl_bankdetails', $bankData);
				$dbError2 = $this->db->error();
            }
        }

        // Step 5: Update/Insert websites
        $websiteTypes = $request->getPost('website_type');
        $websiteUrls  = $request->getPost('website_url');

        if (is_array($websiteUrls)) {
            foreach ($websiteUrls as $i => $url) {
                if (empty($url)) continue;

                $websiteData = [
                    'customer_id'  => $investeeId,
                    'website_type' => $websiteTypes[$i] ?? '',
                    'website_url'  => $url,
                    'added_by'     => session()->get('user_id') ?? 1,
                    'ip_address'   => $request->getIPAddress(),
                    'datetime'     => date('Y-m-d H:i:s'),
                ];

                $existingWebsite = $this->model->get_specific_columns('tbl_website', ['id'], [
                    'customer_id'  => $investeeId,
                    'website_url'  => $url
                ]);

                if (!empty($existingWebsite)) {
                    $this->model->updateRecord('tbl_website', $websiteData, ['id' => $existingWebsite[0]['id']]);
					$dbError3 = $this->db->error();
                } else {
                    $this->model->insert_to_tb('tbl_website', $websiteData);
					$dbError3 = $this->db->error();
                }
            }
        }

        // Step 6: Upload new documents (optional)
        $documents = $request->getFileMultiple('document');
        $docTypes  = $request->getPost('doc_type') ?? [];

        if (is_array($documents)) {
            foreach ($documents as $i => $file) {
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move(WRITEPATH . 'uploads/documents/', $newName);

                    $this->model->insert_to_tb('tbl_documents', [
                        'customer_id' => $investeeId,
                        'doc_type'    => $docTypes[$i] ?? 3,
                        'document'    => $newName,
                        'added_by'    => session()->get('user_id') ?? 1,
                        'ip_address'  => $request->getIPAddress(),
                        'datetime'    => date('Y-m-d H:i:s'),
                        'status'      => 0,
                    ]);
                }
            }
        }

        // Final JSON Response
        return $this->response->setJSON([
            'success'      => true,
             'message' => 'Investor data updated successfully. ' . ($dbError1['message'] ?? ''). ($dbError2['message'] ?? ''). ($dbError3['message'] ?? ''),
            'investee_id'  => $investeeId,
            'profile_id'   => $profileId
        ]);
    }
    // API Controller: ethicb_api
    public function getInvesteeFormData()
    {
        $init = $this->initRequestContext();
        // Generate next reference number (e.g., CLNT001)
        $lastRef = $this->model->getMaxFieldValue('tbl_ethicb_profile', 'reference_no', 'CLNT');

        if ($lastRef) {
            $lastNum = (int)substr($lastRef, 4); // remove 'CLNT'
            $nextRef = 'CLNT' . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nextRef = 'CLNT001';
        }

        // Dropdown data
        $businessTypes = $this->model->get_specific_columns(
            'tbl_business_type',
            ['id', 'business_name'],
            ['status' => 0]
        );

        $industries = $this->model->get_specific_columns(
            'tbl_industry_type',
            ['id', 'industry_type']
        );

        $countries = $this->model->get_specific_columns(
            'tbl_countries',
            ['id', 'name'],
            ['status' => 0]
        );

        return $this->response->setJSON([
            'reference_no'   => $nextRef,
            'businessTypes'  => $businessTypes,
            'industries'     => $industries,
            'countries'      => $countries
        ]);
    }
    public function getProjectFormData($investee_id = null)
    {
        $init = $this->initRequestContext();
        if ($investee_id !== null) {
            $investeeData = $this->model->get_specific_columns(
                'tbl_ethicb_profile',
                ['id', 'customer_name'],
                ['id' => $investee_id, 'status' => 0, 'customer_type' => 1]
            );

            if (!empty($investeeData)) {
                $investee = $investeeData[0];

                $projects = $this->model->get_specific_columns(
                    'tbl_client_projects',
                    ['id', 'project_name'],
                    ['customer_id' => $investee_id, 'status' => 0]
                );

                return $this->response->setJSON([
                    'investee'      => $investee,
                    'projects'      => $projects,
                    'showDropdown'  => false
                ]);
            } else {
                return $this->response->setJSON([
                    'investee'      => ['id' => null, 'customer_name' => 'Invalid Investee'],
                    'projects'      => [],
                    'showDropdown'  => false
                ]);
            }
        }

        // No specific investee, load all
        $investees = $this->model->get_specific_columns(
            'tbl_ethicb_profile',
            ['id', 'customer_name'],
            ['status' => 0, 'customer_type' => 1]
        );

        $projects = $this->model->get_specific_columns(
            'tbl_client_projects',
            ['id', 'project_name', 'customer_id'],
            ['status' => 0]
        );

        return $this->response->setJSON([
            'investees'     => $investees,
            'projects'      => $projects,
            'showDropdown'  => true
        ]);
    }
/*      public function storeProject()
{
    $init = $this->initRequestContext();
    helper(['form', 'url']);

    $request = $this->request;

    // Detect content type and get input accordingly
    if (strpos($request->getHeaderLine('Content-Type'), 'application/json') !== false) {
        $input = $request->getJSON(true); // from raw JSON
    } else {
        $input = $request->getPost(); // from form-data / x-www-form-urlencoded
    }

    log_message('debug', 'Project Input Data: ' . print_r($input, true));

    $data = [
        'project_name'        => $input['project_name'] ?? '',
        'project_description' => $input['project_description'] ?? '',
        'customer_id'         => $input['investee_id'] ?? null,
        'start_date'          => $input['start_date'] ?? null,
        'maturity_date'       => $input['maturity_date'] ?? null,
        'roi_date'            => $input['roi_date'] ?? null,
        'roi_type'            => $input['roi_type'] ?? null,
        'investee_roi_value'  => $input['investee_roi_value'] ?? null,
        'roi_frequency'       => $input['roi_frequency'] ?? null,
        'agency_roi_value'    => $input['agency_roi_value'] ?? null,
        'investment_term'     => $input['investment_term'] ?? null,
        'payout_method'       => $input['payout_method'] ?? null,
        'added_by'            => session()->get('user_id') ?? 1,
        'status'              => 0
    ];
    log_message('error', 'StoreProject Data: ' . print_r($data, true));


    $projectId = $this->model->insert_to_tb('tbl_client_projects', $data);

    if ($projectId) {
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Project added successfully!',
            'project_id' => $projectId
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to add project.'
        ]);
    }
}
	 */
	 
	 
/* 	    public function storeProject()
{
    $init = $this->initRequestContext();
    helper(['form', 'url']);

    $request = $this->request;

    // Detect content type and get input accordingly
    if (strpos($request->getHeaderLine('Content-Type'), 'application/json') !== false) {
        $input = $request->getJSON(true); // from raw JSON
    } else {
        $input = $request->getPost(); // from form-data / x-www-form-urlencoded
    }

    log_message('debug', 'Project Input Data: ' . print_r($input, true));

    $data = [
        'project_name'        => $input['project_name'] ?? '',
        'project_description' => $input['project_description'] ?? '',
        'customer_id'         => $input['investee_id'] ?? null,
        'start_date'          => $input['start_date'] ?? null,
        'maturity_date'       => $input['maturity_date'] ?? null,
        'roi_date'            => $input['roi_date'] ?? null,
        'roi_type'            => $input['roi_type'] ?? null,
        'investee_roi_value'  => $input['investee_roi_value'] ?? null,
        'roi_frequency'       => $input['roi_frequency'] ?? null,
        'agency_roi_value'    => $input['agency_roi_value'] ?? null,
        'investment_term'     => $input['investment_term'] ?? null,
        'payout_method'       => $input['payout_method'] ?? null,
        'added_by'            => session()->get('user_id') ?? 1,
        'status'              => 0
    ];
    log_message('error', 'StoreProject Data: ' . print_r($data, true));


    $projectId = $this->model->insert_to_tb('tbl_client_projects', $data);

    if ($projectId) {
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Project added successfully!',
            'project_id' => $projectId
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to add project.'
        ]);
    }
}
	 
	 
	  */
	 
  public function storeProject()
{
    $init = $this->initRequestContext();
    helper(['form', 'url']);

    $request = $this->request;

    // Detect content type and get input accordingly
    if (strpos($request->getHeaderLine('Content-Type'), 'application/json') !== false) {
        $input = $request->getJSON(true); // from raw JSON
    } else {
        $input = $request->getPost(); // from form-data / x-www-form-urlencoded
    }

    log_message('debug', 'Project Input Data: ' . print_r($input, true));

    $data = [
        'project_name'        => $input['project_name'] ?? '',
        'project_description' => $input['project_description'] ?? '',
        'customer_id'         => $input['investee_id'] ?? null,
        'start_date'          => $input['start_date'] ?? null,
        'maturity_date'       => $input['maturity_date'] ?? null,
        'roi_date'            => $input['roi_date'] ?? null,
        'roi_type'            => $input['roi_type'] ?? null,
        'investee_roi_value'  => $input['investee_roi_value'] ?? null,
        'roi_frequency'       => $input['roi_frequency'] ?? null,
        'agency_roi_value'    => $input['agency_roi_value'] ?? null,
        'investment_term'     => $input['investment_term'] ?? null,
        'payout_method'       => $input['payout_method'] ?? null,
        'added_by'            => session()->get('user_id') ?? 1,
        'status'              => 0,
        'doc_id2'             =>0,
    ];
    log_message('error', 'StoreProject Data: ' . print_r($data, true));


    $projectId = $this->model->insert_to_tb('tbl_client_projects', $data);
    $dbError1 = $this->db->error();

    if ($projectId) {
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Project added successfully!',
            'project_id' => $projectId
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to add project.',
            'error1' =>$dbError1,
        ]);
    }
}
	 
	 
	public function getProjectList()
    {
        $init = $this->initRequestContext();
        $currentPage = $this->request->getVar('page') ?? 1;
        $rows_per_page = 10;
        $start = ($currentPage - 1) * $rows_per_page;
        $search = $this->request->getVar('search') ?? '';

        // Base condition
        $conditions = ['tbl_client_projects.status' => 0];

        // Joins
        $mainTable = 'tbl_client_projects';
        $joins = [
            'tbl_ethicb_profile' => 'tbl_ethicb_profile.id = tbl_client_projects.customer_id',
            'tbl_investment' => 'tbl_investment.project_id = tbl_client_projects.id',
        ];

        // Count total items
        $projectsCount = $this->model->get_specific_columns(
            'tbl_client_projects',
            ['COUNT(DISTINCT tbl_client_projects.id) AS total_count'],
            $conditions
        );
        $totalItems = (int) ($projectsCount[0]['total_count'] ?? 0);
        $totalPages = ceil($totalItems / $rows_per_page);

        // Columns to fetch
        $columns = 'tbl_client_projects.*, 
                tbl_ethicb_profile.customer_name, 
                tbl_ethicb_profile.building_no, 
                tbl_ethicb_profile.street_name, 
                tbl_ethicb_profile.city, 
                COUNT(tbl_investment.investor_id) AS investorCount';

        $groupBy = ['tbl_client_projects.id'];
        $orderBy = ['tbl_client_projects.id' => 'DESC'];

        $projects = $this->model->getJoinedDataPagination(
            $mainTable,
            $joins,
            $columns,
            $conditions,
            'array',
            $groupBy,
            $orderBy,
            $rows_per_page,
            $start
        );

        return $this->response->setJSON([
            'status' => 'success',
            'projects' => $projects,
            'pagination' => [
                'currentPage' => (int) $currentPage,
                'totalPages' => (int) $totalPages,
                'itemsPerPage' => (int) $rows_per_page,
                'totalItems' => $totalItems
            ]
        ]);
    }
    // In your API controller
    public function getProjectDetails($id = null)
    {
        $init = $this->initRequestContext();
        if (!$id) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Project ID is required.'
            ])->setStatusCode(400);
        }

        $mainTable = 'tbl_client_projects cp';

        $joins = [
            'tbl_ethicb_profile AS ep'       => 'ep.id = cp.customer_id',
            'tbl_investment'                 => 'tbl_investment.project_id = cp.id',
            'tbl_ethicb_profile AS investor' => 'investor.id = tbl_investment.investor_id',
        ];

        $columns = [
            'cp.*',
            'ep.customer_name AS client_name',
            'ep.office_number AS client_number',
            'ep.email AS client_email',
            'ep.building_no AS client_building_no',
            'ep.street_name AS client_street',
            'ep.city AS client_city',
            'ep.district AS client_district',
            'ep.country AS client_country',
            'ep.pincode AS client_pincode',
            'tbl_investment.investment_date',
            'tbl_investment.amount',
            'tbl_investment.maturity_date AS investment_maturity_date',
            'tbl_investment.investor_id',
            'investor.customer_name AS investor_name',
            'investor.email AS investor_email',
            'investor.office_number AS investor_office',
            'investor.building_no AS investor_building_no',
            'investor.street_name AS investor_street',
            'investor.district AS investor_district',
            'investor.city AS investor_city',
            'investor.country AS investor_country',
            'investor.pincode AS investor_pincode',
            'investor.priority_level',
            'investor.id AS investor_id',
            'investor.customer_subtype AS investor_type',
        ];

        $conditions = [
            'cp.id' => $id,
            'cp.status' => 0,
        ];

        $result = $this->model->getJoinedData($mainTable, $joins, $columns, $conditions);
        if (empty($result)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Project not found.'
            ])->setStatusCode(404);
        }

        $projects = $result[0];
        $investors = [];
        $investments = [];
        $seenInvestors = [];
        $seenInvestments = [];

        foreach ($result as $row) {
            if (!empty($row['investment_date'])) {
                $investmentKey = $row['investment_date'] . '|' . $row['investor_name'] . '|' . $row['project_name'] . '|' . $row['amount'];
                if (!isset($seenInvestments[$investmentKey])) {
                    $investments[] = [
                        'investment_date' => $row['investment_date'],
                        'investor_name'   => $row['investor_name'],
                        'project_name'    => $row['project_name'],
                        'amount'          => $row['amount'],
                        'maturity_date'   => $row['investment_maturity_date'],
                    ];
                    $seenInvestments[$investmentKey] = true;
                }
            }

            if (!empty($row['investor_id'])) {
                $investorKey = $row['investor_name'] . '|' . $row['investor_email'];
                if (!isset($seenInvestors[$investorKey])) {
                    $investors[] = [
                        'investor_name'        => $row['investor_name'],
                        'investor_email'       => $row['investor_email'],
                        'investor_office'      => $row['investor_office'],
                        'investor_id'          => $row['investor_id'],
                        'investor_building_no' => $row['investor_building_no'],
                        'investor_street'      => $row['investor_street'],
                        'investor_district'    => $row['investor_district'],
                        'investor_city'        => $row['investor_city'],
                        'investor_country'     => $row['investor_country'],
                        'investor_pincode'     => $row['investor_pincode'],
                        'priority_level'       => $row['priority_level'],
                        'investor_type'        => $row['investor_type'],
                    ];
                    $seenInvestors[$investorKey] = true;
                }
            }
        }

        return $this->response->setJSON([
            'status' => 'success',
            'projects' => $projects,
            'investors' => $investors,
            'investments' => $investments,
        ]);
    }
   public function delete_project()
    {
        $init = $this->initRequestContext();
        $id = $this->request->getPost('id') ?? $this->request->getGet('id');

        if (!$id) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Project ID is required.'
            ]);
        }

        $tableName = 'tbl_client_projects';
        $data = ['status' => 1]; // Soft delete
        $conditions = ['id' => $id];

        $updateStatus = $this->model->updateRecord($tableName, $data, $conditions);

        if ($updateStatus) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Project deleted successfully.',
                'project_id' => $id
            ]);
        } else {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Failed to delete project.'
            ]);
        }
    }




public function project_data($id)
    {
        $init = $this->initRequestContext();
        if (!$id) {
            return $this->failNotFound("Project ID is required.");
        }

        $mainTable = 'tbl_client_projects';
        $joins = [
            'tbl_ethicb_profile' => 'tbl_ethicb_profile.id = tbl_client_projects.customer_id',
            'tbl_investment'     => 'tbl_investment.project_id = tbl_client_projects.id',
        ];
        $columns = 'tbl_client_projects.*, 
        tbl_ethicb_profile.id as customer_id, 
        tbl_ethicb_profile.customer_name, 
        tbl_ethicb_profile.building_no, 
        tbl_ethicb_profile.street_name, 
        tbl_ethicb_profile.city,  
        COUNT(DISTINCT CASE WHEN customer_type = 0 THEN tbl_investment.investor_id END) AS investorCount';

        $conditions = ['tbl_client_projects.id' => $id, 'tbl_client_projects.status' => 0];

        $projectData = $this->model->getJoinedData($mainTable, $joins, $columns, $conditions);

        if (empty($projectData)) {
            return $this->failNotFound("Project not found.");
        }

        $cust_id = $projectData[0]['customer_id'];

        // Get related documents
        // $documents = $this->model->get_specific_columns(
        //     'tbl_documents',
        //     ['id', 'doc_type', 'document'],
        //     ['customer_id' => $cust_id, 'status' => 0]
        // );

        return $this->respond([
            'status' => 'success',
            'project' => $projectData[0],
            // 'documents' => $documents,
        ]);
    }
	
	
    
    
    
    
    public function updateROI()
    {
        $init = $this->initRequestContext();
        $roi_id = $this->request->getPost('roi_id');

        if (!$roi_id) {
            return $this->failValidationErrors('ROI ID is required.');
        }

        $data = [
            'added_by'             => session()->get('user_id') ?? 1,
            'ip_address'           => $this->request->getIPAddress(),
            'roi_record_id'        => $this->request->getPost('roi_record_id'),
            'reference_no'         => $this->request->getPost('reference_no'),
            'investor_id'          => $this->request->getPost('investor_id'),
            'investee_id'          => $this->request->getPost('investee_id'),
            'investee_project_id'  => $this->request->getPost('project_id'),
            'payout_method'        => $this->request->getPost('payout_method'),
            'roi_date'             => $this->request->getPost('roi_date'),
            'roi_received_date'    => $this->request->getPost('roi_received_date'),
        ];


        $conditions = ['id' => $roi_id];
        $updateResult = $this->model->updateRecord('tbl_roi_collections', $data, $conditions);

        if ($updateResult) {
            return $this->respond([
                'status' => true,
                'message' => 'ROI record updated successfully.',
                'data' => $data
            ]);
        } else {
            return $this->failServerError('Failed to update ROI record.');
        }
    }
    public function investor_report()
    {
        $init = $this->initRequestContext();
        $mainTable = 'tbl_investment';

        $builder = $this->model->db->table($mainTable);
        $builder->select([
            'investor.id AS investor_id',
            'tbl_investment.amount',
            'investor.customer_name AS investor_name',
            'investor.email',
            'COUNT(tbl_investment.id) AS total_investments',
            'SUM(tbl_investment.amount) AS total_amount',
            'SUM(CASE WHEN tbl_investment.maturity_date > CURDATE() THEN 1 ELSE 0 END) AS active_investments',
            'SUM(CASE WHEN tbl_investment.maturity_date < CURDATE() THEN 1 ELSE 0 END) AS overdue_payments'
        ]);
        $builder->join('tbl_ethicb_profile AS investor', 'investor.id = tbl_investment.investor_id AND investor.customer_type = 0');
        $builder->where('tbl_investment.status', 0);
        $builder->groupBy('investor.id');

        $investors = $builder->get()->getResultArray();

        $totalInvestors = count($investors);
        $totalAmount = array_sum(array_column($investors, 'total_amount'));
        $totalOverdue = array_sum(array_column($investors, 'overdue_payments'));

        return $this->respond([
            'status' => true,
            'message' => 'Investor report generated successfully.',
            'data' => [
                'investors' => $investors,
                'total_investors' => $totalInvestors,
                'total_investment_amount' => $totalAmount,
                'total_overdue_payments' => $totalOverdue
            ]
        ]);
    }

    public function update_project($id = null)
    {
        $init = $this->initRequestContext();
        helper(['form', 'url']);

        try {
            //if (!$this->request->is('post') || !$id) {
			if ($this->request->getMethod() !== 'post' || !$id) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Invalid request or missing project ID'
                ]);
            }

            $postData = $this->request->getPost();
            $docIds = [];

            // Optional file handling
            $files = $this->request->getFiles();
            if ($files && isset($files['documents']) && is_array($files['documents'])) {
                foreach ($files['documents'] as $file) {
                    if ($file->isValid() && !$file->hasMoved()) {
                        $newName = $file->getRandomName();
                        $file->move('uploads/documents/', $newName);

                        $docData = [
                            'document_name' => $file->getClientName(),
                            'file_path'     => 'uploads/documents/' . $newName,
                            'uploaded_at'   => date('Y-m-d H:i:s')
                        ];
                        $doc_id = $this->model->insert_to_tb('tbl_documents', $docData);
                        $docIds[] = $doc_id;
                    }
                }
            }

            // Check required fields
            if (empty($postData['project_name']) || empty($postData['investee_id'])) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Required fields are missing'
                ]);
            }

            $updateData = [
                'project_name'        => $postData['project_name'],
                'customer_id'         => $postData['investee_id'],
                'start_date'          => $postData['start_date'],
                'maturity_date'       => $postData['maturity_date'],
                'roi_type'            => $postData['roi_type'],
                'investee_roi_value'  => $postData['investee_roi_value'],
                'roi_frequency'       => $postData['roi_frequency'],
                'investment_term'     => $postData['investment_term'],
                'added_by'            => session()->get('user_id') ?? 1,
                'status'              => 0
            ];

            if (isset($docIds[0])) {
                $updateData['doc_id'] = $docIds[0];
            }
            if (isset($docIds[1])) {
                $updateData['doc_id2'] = $docIds[1];
            }

            $updated = $this->model->updateRecord('tbl_client_projects', $updateData, ['id' => $id]);

            if ($updated) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Project updated successfully',
                    'inserted_doc_ids' => $docIds
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to update project or no changes made.'
                ]);
            }
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Server error: ' . $e->getMessage()
            ]);
        }
    }

    public function investmentreport()
    {
        $init = $this->initRequestContext();
        $mainTable = 'tbl_investment AS invmts';

        $joins = [
            'tbl_client_projects AS pjct' => 'pjct.id = invmts.project_id',
            'tbl_ethicb_profile AS investor' => 'investor.id = invmts.investor_id AND investor.customer_type = 0',
            'tbl_ethicb_profile AS investee' => 'investee.id = invmts.client_id AND investee.customer_type = 1',
            'tbl_roi_collections AS roi' => 'roi.investment_id = invmts.id'
        ];

        $columns = [
            'invmts.*',
            'investor.customer_name AS investor_name',
            'investee.customer_name AS investee_name',
            'pjct.investment_term AS investment_term',
            'pjct.investee_roi_value AS investee_roi_value',
            'pjct.roi_type AS roi_type',
            'roi.roi_date AS roi_date'
        ];

        $conditions = ['invmts.status' => 0];

        $data = $this->model->getJoinedDataPagination(
            $mainTable,
            $joins,
            $columns,
            $conditions,
            'array',
            '',
            ['invmts.id' => 'DESC']
        );

        // Summary stats
        $totalInvestments = $this->model->db->table('tbl_investment')->where('status', 0)->countAllResults();

        $totalAmount = $this->model->db->table('tbl_investment')
            ->select('SUM(total_amount) as total')
            ->where('status', 0)
            ->get()
            ->getRowArray();

        $active_investments = $this->model->db->table('tbl_investment')
            ->where('status', 0)
            ->where('maturity_date >', date('Y-m-d'))
            ->countAllResults();

        $overdue_payments = $this->model->db->table('tbl_investment')
            ->where('status', 0)
            ->where('maturity_date <', date('Y-m-d'))
            ->countAllResults();

        return $this->respond([
            'status' => true,
            'message' => 'Investment report generated successfully.',
            'data' => [
                'investments' => $data,
                'total_investments' => $totalInvestments,
                'total_amount' => $totalAmount['total'] ?? 0,
                'active_investments' => $active_investments,
                'overdue_payments' => $overdue_payments
            ]
        ]);
    }
    public function investmentview()
    {
        $init = $this->initRequestContext();
        $id = $this->request->getGet('id');
        if (!$id || !is_numeric($id)) {
            return $this->respond([
                'status' => false,
                'message' => 'Invalid investment ID.',
                'data' => []
            ]);
        }

        $mainTable = 'tbl_investment';
        $joins = [
            'tbl_ethicb_profile AS investor' => 'investor.id = tbl_investment.investor_id',
            'tbl_ethicb_profile AS investee' => 'investee.id = tbl_investment.client_id',
            'tbl_client_projects' => 'tbl_client_projects.id = tbl_investment.project_id',
            'tbl_countries' => 'tbl_countries.id = tbl_investment.currency'
        ];

        $columns = 'tbl_investment.*, 
                investor.customer_name AS investor_name, 
                investee.customer_name AS investee_name, 
                tbl_client_projects.project_name,
                tbl_countries.currency,
                tbl_client_projects.investee_roi_value, 
                tbl_client_projects.agency_roi_value,
                (tbl_client_projects.investee_roi_value - tbl_client_projects.agency_roi_value) as roi_difference';

        $conditions = [
            'tbl_investment.id' => $id,
            'tbl_investment.status' => 0,
            'tbl_countries.status' => 0
        ];

        $investment = $this->model->getJoinedData($mainTable, $joins, $columns, $conditions, 'row');

        if (empty($investment)) {
            return $this->respond([
                'status' => false,
                'message' => 'Investment not found.',
                'data' => []
            ]);
        }

        // Fetch documents
        $documents = $this->model->get_specific_columns(
            'tbl_documents',
            ['doc_type', 'document'],
            ['investment_id' => $id, 'status' => 0]
        );

        $agreementDoc = null;
        $additionalDocs = [];

        foreach ($documents as $doc) {
            if ($doc['doc_type'] == 2) {
                $agreementDoc = $doc;
            } elseif ($doc['doc_type'] == 3) {
                $additionalDocs[] = $doc;
            }
        }

        return $this->respond([
            'status' => true,
            'message' => 'Investment data fetched successfully.',
            'data' => [
                'investment' => $investment,
                'agreementDoc' => $agreementDoc,
                'additionalDocs' => $additionalDocs
            ]
        ]);
    }

    public function deleteInvestment()
    {
        $init = $this->initRequestContext();
        $id = $this->request->getGet('id');  // Using GET for API

        if (empty($id)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Investment ID is required.'
            ]);
        }

        $conditions = ['id' => $id];
        $data = ['status' => 1]; // Soft delete

        // Optional: Check if investment exists before deleting
        $investment = $this->model->get_specific_columns('tbl_investment', 'id', $conditions);

        if (empty($investment)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Investment not found.'
            ]);
        }

        // Perform update
        $updateResult = $this->model->updateRecord('tbl_investment', $data, $conditions);

        return $this->response->setJSON([
            'status' => $updateResult ? true : false,
            'message' => $updateResult ? 'Investment deleted successfully.' : 'Failed to delete investment.'
        ]);
    }

    public function investment_update()
    {
        $init = $this->initRequestContext();
        $id = $this->request->getPost('inv_id');

        // Validate ID
        if (!$id || !is_numeric($id)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => $this->request->getPost()
            ]);
        }

        // 1. Get posted investment data
        $investmentData = [
            'investment_date'    => $this->request->getPost('investment_date'),
            'investor_id'        => $this->request->getPost('investor_id'),
            'client_id'          => $this->request->getPost('investee_id'),
            'project_id'         => $this->request->getPost('project_id'),
            'amount'             => $this->request->getPost('amount'),
            'conversion_rate'    => $this->request->getPost('conversion_rate'),
            'total_amount'       => $this->request->getPost('total_amount'),
            'currency'           => $this->request->getPost('currency'),
            'maturity_date'      => $this->request->getPost('matured_date'),
            'payment_status'     => $this->request->getPost('payment_status'),
            'paid_amount'        => $this->request->getPost('paid_amount'),
            'balance_amount'     => $this->request->getPost('balance_amount'),
            'next_payment_date'  => $this->request->getPost('next_payment_date'),
        ];

        // 2. Update main investment record
        $updated = $this->model->updateRecord('tbl_investment', $investmentData, ['id' => $id]);

        // 3. Handle agreement_doc
        $agreementDoc = $this->request->getFile('agreement_doc');
        if ($agreementDoc && $agreementDoc->isValid() && !$agreementDoc->hasMoved()) {
            $fileName = $agreementDoc->getRandomName();
            $agreementDoc->move(FCPATH . 'uploads/documents', $fileName);

            $docData = [
                'investment_id' => $id,
                'document'      => $fileName,
                'doc_type'      => 'agreement',
                'status'        => 0
            ];

            $existing = $this->model->get_specific_columns(
                'tbl_documents',
                ['document'],
                ['investment_id' => $id, 'doc_type' => 'agreement']
            );

            if (!empty($existing)) {
                $this->model->updateRecord('tbl_documents', $docData, [
                    'investment_id' => $id,
                    'doc_type'      => 'agreement'
                ]);
            } else {
                $this->model->insert_to_tb('tbl_documents', $docData);
            }
        }

        // 4. Handle multiple additional_docs
        $additionalDocs = $this->request->getFiles()['additional_docs'] ?? [];
        foreach ($additionalDocs as $file) {
            if ($file->isValid() && !$file->hasMoved()) {
                $fileName = $file->getRandomName();
                $file->move(FCPATH . 'uploads/documents', $fileName);

                $docData = [
                    'investment_id' => $id,
                    'document'      => $fileName,
                    'doc_type'      => 'additional',
                    'status'        => 0
                ];

                $this->model->insert_to_tb('tbl_documents', $docData);
            }
        }

        // 5. JSON response
        if ($updated) {
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Investment updated successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Failed to update investment.'
            ]);
        }
    }

 public function getEditInvestment()
    {
        $init = $this->initRequestContext();
        $id = $this->request->getGet('id');

        if (!$id || !is_numeric($id)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid investment ID.'
            ]);
        }

        $mainTable = 'tbl_investment';
        $joins = [
            'tbl_ethicb_profile AS investor' => 'investor.id = tbl_investment.investor_id',
            'tbl_ethicb_profile AS investee' => 'investee.id = tbl_investment.client_id',
        ];

        $columns = 'tbl_investment.*, investor.customer_name AS investor_name, investee.customer_name AS investee_name';
        $conditions = [
            'tbl_investment.id' => $id,
            'tbl_investment.status' => 0
        ];

        $investment = $this->model->getJoinedData($mainTable, $joins, $columns, $conditions, 'row');

        if (empty($investment)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Investment not found.'
            ]);
        }

        $clients = $this->model->get_specific_columns(
            'tbl_ethicb_profile',
            ['id', 'customer_name'],
            ['status' => 0, 'customer_type' => 1]
        );

        $investors = $this->model->get_specific_columns(
            'tbl_ethicb_profile',
            ['id', 'customer_name'],
            ['status' => 0, 'customer_type' => 0]
        );

        $projects = $this->model->get_specific_columns(
            'tbl_client_projects',
            ['id', 'project_name'],
            ['status' => 0]
        );

        $currencies = $this->model->get_specific_columns(
            'tbl_countries',
            ['id', 'currency'],
            ['status' => 0]
        );

        // $documents = $this->model->get_specific_columns(
        //     'tbl_documents',
        //     ['idcards_id', 'image'],
        //     ['id' => $id, 'status' => 0]
        // );

        $agreement_doc = null;
        $additional_docs = [];

        // foreach ($documents as $doc) {
        //     if (!isset($doc['doc_type']) || !isset($doc['document'])) continue;

        //     if ($doc['doc_type'] == 2) {
        //         $agreement_doc = $doc;
        //     } elseif ($doc['doc_type'] == 3) {
        //         $additional_docs[] = $doc;
        //     }
        // }

        return $this->response->setJSON([
            'status' => true,
            'investment' => $investment,
            'clients' => $clients,
            'investors' => $investors,
            'currencies' => $currencies,
            'projects' => $projects,
            'agreement_doc' => $agreement_doc,
            'additional_docs' => $additional_docs
        ]);
    }
   

    public function getEditROICollection()
    {
        $init = $this->initRequestContext();
        $roi_id = $this->request->getGet('id') ?? $this->request->getPost('id') ?? null;

        if (!$roi_id) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'ROI ID is required.'
            ]);
        }

        $tableName = 'tbl_roi_collections roic';

        $joins = [
            'tbl_investment inv'                   => 'roic.investment_id = inv.id',
            'tbl_ethicb_profile AS investor'       => 'investor.id = roic.investor_id AND investor.customer_type = 0',
            'tbl_ethicb_profile AS client'         => 'client.id = roic.investee_id AND client.customer_type = 1',
            'tbl_client_projects pjct'             => 'pjct.id = inv.project_id',
        ];

        $columns = [
            'roic.id AS roi_id',
            'roic.roi_record_id',
            'roic.investment_id',
            'roic.reference_no',
            'roic.investor_id',
            'roic.investee_id',
            'roic.roi_received_date',
            'roic.investee_project_id AS project_id',
            'roic.payout_method',
            'roic.status',
            'roic.roi_date',
            'inv.investment_date',
            'pjct.project_name',
            'pjct.roi_type',
            'pjct.roi_frequency',
            'pjct.investee_roi_value',
            'investor.customer_name AS investor_name',
            'investor.office_number AS investor_contact',
            'client.customer_name AS investee_name',
            'client.office_number AS investee_contact',
        ];

        $conditions = ['roic.id' => $roi_id];

        $result = $this->model->getJoinedData(
            $tableName,
            $joins,
            $columns,
            $conditions,
            'array'
        );

        if (!empty($result)) {
            return $this->response->setJSON([
                'status' => true,
                'roi' => $result[0]
            ]);
        } else {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'ROI Collection not found.'
            ]);
        }
    }



    public function saveBusinessType()
    {
        $init = $this->initRequestContext();
        // Get JSON payload as associative array
        $data = $this->request->getJSON(true); // true = return as array

        $business_name = $data['business_name'] ?? null;

        if (empty($business_name)) {
            return $this->respond([
                'status' => false,
                'message' => 'Business Type name is required.'
            ]);
        }

        $insertId = $this->model->insert_to_tb('tbl_business_type', [
            'business_name' => $business_name,
            'status' => 0
        ]);

        return $this->respond([
            'status'  => true,
            'message' => 'Business Type added successfully.',
            'id'      => $insertId,
            'name'    => $business_name
        ]);
    }

    public function saveIndustryType()
    {
        $init = $this->initRequestContext();
        // ✅ Decode JSON input properly
        $data = $this->request->getJSON(true);  // <-- NOT getPost()
        $industry_type = $data['industry_type'] ?? null;

        if (empty($industry_type)) {
            return $this->respond([
                'status' => false,
                'message' => 'Industry Type name is required.'
            ]);
        }

        $insertId = $this->model->insert_to_tb('tbl_industry_type', [
            'industry_type' => $industry_type,
            'status' => 0
        ]);

        return $this->respond([
            'status'  => true,
            'message' => 'Industry Type added successfully.',
            'id'      => $insertId,
            'name'    => $industry_type
        ]);
    }

    public function addPaymentAPI()
    {
        $init = $this->initRequestContext();
        // Decode raw JSON input
        $json = $this->request->getBody();
        $data = json_decode($json, true);

        // Extract input values
        $investmentId     = $data['investment_id'] ?? null;
        $previousBalance  = (float) ($data['previousBalance'] ?? 0);
        $paidAmount       = (float) ($data['paidAmount'] ?? 0);
        $currentBalance   = (float) ($data['currentBalance'] ?? 0);
        $nextPaymentDate  = $data['nextPaymentDate'] ?? null;

        // ✅ Input validation
        if (!$investmentId || $paidAmount < 0 || $currentBalance < 0) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Invalid input values.'
            ])->setStatusCode(400);
        }

        // ✅ Fetch current paid amount from DB
        $current = $this->model->get_specific_columns('tbl_investment', ['paid_amount'], ['id' => $investmentId]);
        $existingPaid = (float) ($current[0]['paid_amount'] ?? 0);

        // ✅ Calculate updated paid amount
        $updatedPaidAmount = $existingPaid + $paidAmount;

        // ✅ Prepare update payload
        $updateData = [
            'paid_amount'       => $updatedPaidAmount,
            'balance_amount'    => $currentBalance,
            'next_payment_date' => $nextPaymentDate
        ];

        // ✅ Perform update
        $updated = $this->model->updateRecord('tbl_investment', $updateData, ['id' => $investmentId]);

        // ✅ Return JSON response
        if ($updated) {
            return $this->response->setJSON([
                'status'  => true,
                'message' => 'Payment updated successfully.',
                'updated_paid_amount' => $updatedPaidAmount
            ]);
        }

        return $this->response->setJSON([
            'status'  => false,
            'message' => 'Failed to update payment.'
        ])->setStatusCode(500);
    }


    public function project_report()
    {
        $init = $this->initRequestContext();
        $builder = $this->model->db->table('tbl_investment AS i');

        $builder->select([
            'p.id AS project_id',
            'p.project_name',
            'e.customer_name',

            'COUNT(i.id) AS total_investments',
            'SUM(i.amount) AS total_raised',
            'SUM(i.total_amount) AS total_project_amount', // NEW: Sum of total_amount per project
            'SUM(CASE WHEN i.maturity_date > CURDATE() THEN 1 ELSE 0 END) AS active_investments',
            'SUM(CASE WHEN i.maturity_date < CURDATE() THEN i.amount ELSE 0 END) AS overdue_amount'
        ]);

        $builder->join('tbl_client_projects AS p', 'p.id = i.project_id');
        $builder->join('tbl_ethicb_profile AS e', 'e.id = p.customer_id');
        $builder->where('i.status', 0);
        $builder->groupBy(['p.id', 'p.project_name', 'e.customer_name']); // Ensure proper grouping for all selected fields

        $projects = $builder->get()->getResultArray();

        $totalProjects = count($projects);
        $totalRaised = array_sum(array_column($projects, 'total_raised'));
        $totalOverdue = array_sum(array_column($projects, 'overdue_amount'));
        $totalProjectAmount = array_sum(array_column($projects, 'total_project_amount'));

        return $this->respond([
            'status' => true,
            'message' => 'Project-wise report generated successfully.',
            'data' => [
                'projects' => $projects,
                'total_projects' => $totalProjects,
                'total_raised_amount' => $totalRaised,
                'total_overdue_amount' => $totalOverdue,
                'total_project_amount' => $totalProjectAmount // Optional: total across all projects
            ]
        ]);
    }


    public function investee_report()
    {
        $init = $this->initRequestContext();
        $mainTable = 'tbl_investment';

        $builder = $this->model->db->table($mainTable);
        $builder->select([
            'investee.id AS investee_id',
            'tbl_investment.amount',
            'investee.customer_name AS investee_name',
            'investee.email',
            'COUNT(tbl_investment.id) AS total_rounds',
            'SUM(tbl_investment.amount) AS raised_amount',
            'SUM(CASE WHEN tbl_investment.maturity_date > CURDATE() THEN 1 ELSE 0 END) AS active_rounds',
            'SUM(CASE WHEN tbl_investment.maturity_date < CURDATE() THEN tbl_investment.amount ELSE 0 END) AS pending_amount'
        ]);

        // FIXED JOIN based on actual foreign key column
        $builder->join('tbl_ethicb_profile AS investee', 'investee.id = tbl_investment.client_id AND investee.customer_type = 1');
        $builder->where('tbl_investment.status', 0);
        $builder->groupBy('investee.id');

        $investees = $builder->get()->getResultArray();

        $totalInvestees = count($investees);
        $totalRaisedAmount = array_sum(array_column($investees, 'raised_amount'));
        $totalPendingAmount = array_sum(array_column($investees, 'pending_amount'));

        return $this->respond([
            'status' => true,
            'message' => 'Investee report generated successfully.',
            'data' => [
                'investees' => $investees,
                'total_investees' => $totalInvestees,
                'total_raised_amount' => $totalRaisedAmount,
                'total_pending_amount' => $totalPendingAmount
            ]
        ]);
    }
}
