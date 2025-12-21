<?php


namespace Google\Service\ApiKeysService;

class V2ApiTarget extends \Google\Collection
{
  protected $collection_key = 'methods';
  
  public $methods;
  
  public $service;

  
  public function setMethods($methods)
  {
    $this->methods = $methods;
  }
  
  public function getMethods()
  {
    return $this->methods;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(V2ApiTarget::class, 'Google_Service_ApiKeysService_V2ApiTarget');
