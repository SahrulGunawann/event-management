<?php


namespace Google\Service\Monitoring;

class CloudEndpoints extends \Google\Model
{
  
  public $service;

  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(CloudEndpoints::class, 'Google_Service_Monitoring_CloudEndpoints');
