<?php


namespace Google\Service\AlertCenter;

class RequestInfo extends \Google\Collection
{
  protected $collection_key = 'appDeveloperEmail';
  
  public $appDeveloperEmail;
  
  public $appKey;
  
  public $numberOfRequests;

  
  public function setAppDeveloperEmail($appDeveloperEmail)
  {
    $this->appDeveloperEmail = $appDeveloperEmail;
  }
  
  public function getAppDeveloperEmail()
  {
    return $this->appDeveloperEmail;
  }
  
  public function setAppKey($appKey)
  {
    $this->appKey = $appKey;
  }
  
  public function getAppKey()
  {
    return $this->appKey;
  }
  
  public function setNumberOfRequests($numberOfRequests)
  {
    $this->numberOfRequests = $numberOfRequests;
  }
  
  public function getNumberOfRequests()
  {
    return $this->numberOfRequests;
  }
}


class_alias(RequestInfo::class, 'Google_Service_AlertCenter_RequestInfo');
