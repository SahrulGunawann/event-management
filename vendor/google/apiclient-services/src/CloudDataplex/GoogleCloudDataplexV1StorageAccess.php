<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1StorageAccess extends \Google\Model
{
  
  public const READ_ACCESS_MODE_UNSPECIFIED = 'ACCESS_MODE_UNSPECIFIED';
  
  public const READ_DIRECT = 'DIRECT';
  
  public const READ_MANAGED = 'MANAGED';
  
  public $read;

  
  public function setRead($read)
  {
    $this->read = $read;
  }
  
  public function getRead()
  {
    return $this->read;
  }
}


class_alias(GoogleCloudDataplexV1StorageAccess::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1StorageAccess');
