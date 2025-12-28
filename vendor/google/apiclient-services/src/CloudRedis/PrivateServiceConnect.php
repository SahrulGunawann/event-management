<?php


namespace Google\Service\CloudRedis;

class PrivateServiceConnect extends \Google\Model
{
  
  public $pscService;
  
  public $pscServiceRoute;

  
  public function setPscService($pscService)
  {
    $this->pscService = $pscService;
  }
  
  public function getPscService()
  {
    return $this->pscService;
  }
  
  public function setPscServiceRoute($pscServiceRoute)
  {
    $this->pscServiceRoute = $pscServiceRoute;
  }
  
  public function getPscServiceRoute()
  {
    return $this->pscServiceRoute;
  }
}


class_alias(PrivateServiceConnect::class, 'Google_Service_CloudRedis_PrivateServiceConnect');
