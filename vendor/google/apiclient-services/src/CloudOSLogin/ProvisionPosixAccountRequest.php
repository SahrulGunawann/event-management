<?php


namespace Google\Service\CloudOSLogin;

class ProvisionPosixAccountRequest extends \Google\Collection
{
  protected $collection_key = 'regions';
  
  public $regions;

  
  public function setRegions($regions)
  {
    $this->regions = $regions;
  }
  
  public function getRegions()
  {
    return $this->regions;
  }
}


class_alias(ProvisionPosixAccountRequest::class, 'Google_Service_CloudOSLogin_ProvisionPosixAccountRequest');
