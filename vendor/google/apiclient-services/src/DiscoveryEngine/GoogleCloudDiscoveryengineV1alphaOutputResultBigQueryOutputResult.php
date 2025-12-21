<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaOutputResultBigQueryOutputResult extends \Google\Model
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


class_alias(GoogleCloudDiscoveryengineV1alphaOutputResultBigQueryOutputResult::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaOutputResultBigQueryOutputResult');
