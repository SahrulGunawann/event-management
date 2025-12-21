<?php


namespace Google\Service\Bigquery;

class RowAccessPolicyReference extends \Google\Model
{
  
  public $datasetId;
  
  public $policyId;
  
  public $projectId;
  
  public $tableId;

  
  public function setDatasetId($datasetId)
  {
    $this->datasetId = $datasetId;
  }
  
  public function getDatasetId()
  {
    return $this->datasetId;
  }
  
  public function setPolicyId($policyId)
  {
    $this->policyId = $policyId;
  }
  
  public function getPolicyId()
  {
    return $this->policyId;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setTableId($tableId)
  {
    $this->tableId = $tableId;
  }
  
  public function getTableId()
  {
    return $this->tableId;
  }
}


class_alias(RowAccessPolicyReference::class, 'Google_Service_Bigquery_RowAccessPolicyReference');
