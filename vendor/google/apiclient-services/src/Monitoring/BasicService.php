<?php


namespace Google\Service\Monitoring;

class BasicService extends \Google\Model
{
  
  public $serviceLabels;
  
  public $serviceType;

  
  public function setServiceLabels($serviceLabels)
  {
    $this->serviceLabels = $serviceLabels;
  }
  
  public function getServiceLabels()
  {
    return $this->serviceLabels;
  }
  
  public function setServiceType($serviceType)
  {
    $this->serviceType = $serviceType;
  }
  
  public function getServiceType()
  {
    return $this->serviceType;
  }
}


class_alias(BasicService::class, 'Google_Service_Monitoring_BasicService');
