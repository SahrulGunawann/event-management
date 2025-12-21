<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TableReference extends \Google\Model
{
  
  public $datasetId;
  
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


class_alias(GooglePrivacyDlpV2TableReference::class, 'Google_Service_DLP_GooglePrivacyDlpV2TableReference');
