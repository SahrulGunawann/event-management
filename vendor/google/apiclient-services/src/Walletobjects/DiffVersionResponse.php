<?php


namespace Google\Service\Walletobjects;

class DiffVersionResponse extends \Google\Model
{
  
  public $objectSizeBytes;
  
  public $objectVersion;

  
  public function setObjectSizeBytes($objectSizeBytes)
  {
    $this->objectSizeBytes = $objectSizeBytes;
  }
  
  public function getObjectSizeBytes()
  {
    return $this->objectSizeBytes;
  }
  
  public function setObjectVersion($objectVersion)
  {
    $this->objectVersion = $objectVersion;
  }
  
  public function getObjectVersion()
  {
    return $this->objectVersion;
  }
}


class_alias(DiffVersionResponse::class, 'Google_Service_Walletobjects_DiffVersionResponse');
