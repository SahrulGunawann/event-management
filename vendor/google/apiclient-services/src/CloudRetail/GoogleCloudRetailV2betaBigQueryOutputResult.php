<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2betaBigQueryOutputResult extends \Google\Model
{
  
  public $datasetId;
  
  public $tableId;

  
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
}


class_alias(GoogleCloudRetailV2betaBigQueryOutputResult::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2betaBigQueryOutputResult');
