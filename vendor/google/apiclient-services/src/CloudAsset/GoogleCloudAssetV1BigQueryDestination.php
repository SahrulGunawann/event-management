<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1BigQueryDestination extends \Google\Model
{
  
  public const PARTITION_KEY_PARTITION_KEY_UNSPECIFIED = 'PARTITION_KEY_UNSPECIFIED';
  
  public const PARTITION_KEY_REQUEST_TIME = 'REQUEST_TIME';
  
  public $dataset;
  
  public $partitionKey;
  
  public $tablePrefix;
  
  public $writeDisposition;

  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
  
  public function setPartitionKey($partitionKey)
  {
    $this->partitionKey = $partitionKey;
  }
  
  public function getPartitionKey()
  {
    return $this->partitionKey;
  }
  
  public function setTablePrefix($tablePrefix)
  {
    $this->tablePrefix = $tablePrefix;
  }
  
  public function getTablePrefix()
  {
    return $this->tablePrefix;
  }
  
  public function setWriteDisposition($writeDisposition)
  {
    $this->writeDisposition = $writeDisposition;
  }
  
  public function getWriteDisposition()
  {
    return $this->writeDisposition;
  }
}


class_alias(GoogleCloudAssetV1BigQueryDestination::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1BigQueryDestination');
