<?php


namespace Google\Service\ServiceUsage;

class GoogleApiServiceusageV2alphaEnableRule extends \Google\Collection
{
  protected $collection_key = 'services';
  
  public $services;

  
  public function setServices($services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
}


class_alias(GoogleApiServiceusageV2alphaEnableRule::class, 'Google_Service_ServiceUsage_GoogleApiServiceusageV2alphaEnableRule');
