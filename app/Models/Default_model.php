<?php

namespace App\Models;

use CodeIgniter\Model;

class Default_model extends Model
{
    //protected $table = 'tbl_crm_profile';
    // protected $primaryKey = 'id';
    // protected $returnType = 'array';

    protected $allowedFields = [];



    public function insert_to_tb($tableName, $data)
    {
        $this->db->table($tableName)->insert($data);
        return $this->db->insertID(); // Returns the last inserted ID
    }
    // public function get_specific_columns($table_name, $columns, $where_condition = null)
    // {
    //     $builder = $this->db->table($table_name)->select($columns);

    //     if ($where_condition) {
    //         $builder->where($where_condition);
    //     }


    //     return $builder->get()->getResultArray();
    // }


    public function get_specific_columns($table_name, $columns, $where_condition = null)
    {
        $builder = $this->db->table($table_name)->select($columns);

        if ($where_condition) {
            $builder->where($where_condition);
        }

        $query = $builder->get();

        if ($query === false) {
            // Log DB error details for debugging
            log_message('error', 'DB Error in get_specific_columns: ' . print_r($this->db->error(), true));
            log_message('error', 'Last Query: ' . $this->db->getLastQuery());
            return [];
        }

        return $query->getResultArray();
    }

    public function getJoinedDataPagination(
        $mainTable,               // Main table name
        $joins = [],              // Array of joins (key = table, value = condition)
        $columns = '*',           // Columns to select
        $conditions = [],         // WHERE conditions
        $returnType = 'array',    // Return type: 'array' or 'row'
        $groupBy = '',              // Group By column(s)
        $orderBy = [],              // Order By column(s)
        $limit = 0,               // Limit for pagination
        $start = 0                // Offset for pagination
    ) {
        // Build query with selected columns
        $builder = $this->db->table($mainTable)->select($columns);

        // ✅ Apply joins dynamically if provided
        if (!empty($joins)) {
            foreach ($joins as $table => $condition) {
                $builder->join($table, $condition, 'left'); // Using LEFT JOIN by default
            }
        }

        // ✅ Apply conditions if provided
        if (!empty($conditions)) {
            $builder->where($conditions);
        }

        // ✅ Apply GROUP BY if provided
        if (!empty($groupBy)) {
            if (is_array($groupBy)) {
                $builder->groupBy(implode(', ', $groupBy));
            } else {
                $builder->groupBy($groupBy);
            }
        }
        if (!empty($orderBy)) {
            foreach ($orderBy as $column => $direction) {
                $builder->orderBy($column, $direction);
            }
        }
        // ✅ Apply limit and offset for pagination
        if ($limit > 0) {
            $builder->limit($limit, $start);
        }

        // ✅ Fetch data based on return type
        $query = $builder->get();

        // Return single row or multiple rows based on returnType
        if ($returnType === 'row') {
            return $query->getRowArray(); // Single row
        } else {
            return $query->getResultArray(); // Multiple rows
        }
    }

    public function getLatestFieldValue(string $table, string $field, array $where = []): ?string
    {
        $builder = $this->db->table($table);
        $builder->select($field);
        foreach ($where as $key => $value) {
            $builder->where($key, $value);
        }
        $builder->selectMax('next_roi_date');
        $query = $builder->get();
        $row = $query->getRow();

        return $row ? $row->$field : null;
    }

    public function updateRecord($table, $data, $conditions)
    {
        return $this->db->table($table)
            ->set($data)
            ->where($conditions)
            ->update();
    }

    public function getJoinedData($mainTable, $joins, $columns, $conditions = [], $returnType = 'array', $groupBy = '', $orderBy = [])
    {
        // Handle both string and array inputs for columns
        $selectColumns = is_array($columns) ? implode(', ', $columns) : $columns;

        $builder = $this->db->table($mainTable)->select($selectColumns);
        // Loop through joins and apply them
        foreach ($joins as $table => $condition) {
            $builder->join($table, $condition, 'left'); // Using LEFT JOIN
        }
        // Apply conditions if provided
        if (!empty($conditions)) {
            $builder->where($conditions);
        }
        // Apply group by if provided
        if (!empty($groupBy)) {
            $builder->groupBy($groupBy);
        }
        // Apply order by if provided

        if (!empty($orderBy) && is_array($orderBy)) {
            foreach ($orderBy as $column => $direction) {
                if (is_string($column) && is_string($direction)) {
                    $builder->orderBy($column, $direction);
                }
            }
        }

        // Fetch data based on return type
        if ($returnType === 'row') {
            return $builder->get()->getRowArray(); // Single row
        } else {
            return $builder->get()->getResultArray(); // Multiple rows
        }
    }
    public function resolvePaymentFromName($investorClientFlag, $paymentFromId)
    {
        $table      = $investorClientFlag == '0' ? 'tbl_investor' : 'tbl_investee';
        $select     = $investorClientFlag == '0' ? 'investor_name' : 'company_name';
        $whereField = $investorClientFlag == '0' ? 'id' : 'investee_id';

        $result = $this->db->table($table)
            ->select($select)
            ->where($whereField, $paymentFromId)
            ->get()
            ->getRowArray();

        return $result[$select] ?? ($investorClientFlag == '0' ? 'Unknown Investor' : 'Unknown Client');
    }
    public function getMaxFieldValue($table, $field, $prefix = '')
    {
        $builder = $this->db->table($table);
        $builder->select($field);
        $builder->like($field, $prefix, 'after');
        $builder->orderBy($field, 'DESC');
        $builder->limit(1);
        $query = $builder->get();
        $row = $query->getRow();
        return $row ? $row->$field : null;
    }
    public function update_Record($tableName, $data, $conditions)
    {
        $builder = $this->db->table($tableName);
        $builder->where($conditions);
        $builder->update($data);

        // Extract ID from conditions
        return $conditions['id'] ?? null;
    }
}
