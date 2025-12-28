<?php


namespace Google\Service\StorageBatchOperations;

class Manifest extends \Google\Model
{
  
  public $manifestLocation;

  
  public function setManifestLocation($manifestLocation)
  {
    $this->manifestLocation = $manifestLocation;
  }
  
  public function getManifestLocation()
  {
    return $this->manifestLocation;
  }
}


class_alias(Manifest::class, 'Google_Service_StorageBatchOperations_Manifest');
