<?php


namespace Google\Service\CloudAsset;

class PartitionSpec extends \Google\Model
{
  
  public const PARTITION_KEY_PARTITION_KEY_UNSPECIFIED = 'PARTITION_KEY_UNSPECIFIED';
  
  public const PARTITION_KEY_READ_TIME = 'READ_TIME';
  
  public const PARTITION_KEY_REQUEST_TIME = 'REQUEST_TIME';
  
  public $partitionKey;

  
  public function setPartitionKey($partitionKey)
  {
    $this->partitionKey = $partitionKey;
  }
  
  public function getPartitionKey()
  {
    return $this->partitionKey;
  }
}


class_alias(PartitionSpec::class, 'Google_Service_CloudAsset_PartitionSpec');
