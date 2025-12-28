<?php


namespace Google\Service\Sheets;

class BigQueryTableSpec extends \Google\Model
{
  
  public $datasetId;
  
  public $tableId;
  
  public $tableProjectId;

  
  public function setDatasetId($datasetId)
  {
    $this->datasetId = $datasetId;
  }
  
  public function getDatasetId()
  {
    return $this->datasetId;
  }
  
  public function setTableId($tableId)
  {
    $this->tableId = $tableId;
  }
  
  public function getTableId()
  {
    return $this->tableId;
  }
  
  public function setTableProjectId($tableProjectId)
  {
    $this->tableProjectId = $tableProjectId;
  }
  
  public function getTableProjectId()
  {
    return $this->tableProjectId;
  }
}


class_alias(BigQueryTableSpec::class, 'Google_Service_Sheets_BigQueryTableSpec');
