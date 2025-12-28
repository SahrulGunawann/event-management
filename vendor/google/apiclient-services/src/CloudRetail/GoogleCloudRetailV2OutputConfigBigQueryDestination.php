<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2OutputConfigBigQueryDestination extends \Google\Model
{
  
  public $datasetId;
  
  public $tableIdPrefix;
  
  public $tableType;

  
  public function setDatasetId($datasetId)
  {
    $this->datasetId = $datasetId;
  }
  
  public function getDatasetId()
  {
    return $this->datasetId;
  }
  
  public function setTableIdPrefix($tableIdPrefix)
  {
    $this->tableIdPrefix = $tableIdPrefix;
  }
  
  public function getTableIdPrefix()
  {
    return $this->tableIdPrefix;
  }
  
  public function setTableType($tableType)
  {
    $this->tableType = $tableType;
  }
  
  public function getTableType()
  {
    return $this->tableType;
  }
}


class_alias(GoogleCloudRetailV2OutputConfigBigQueryDestination::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2OutputConfigBigQueryDestination');
