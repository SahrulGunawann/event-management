<?php


namespace Google\Service\PlayIntegrity;

class PcRequestDetails extends \Google\Model
{
  
  public $requestHash;
  
  public $requestPackageName;
  
  public $requestTime;

  
  public function setRequestHash($requestHash)
  {
    $this->requestHash = $requestHash;
  }
  
  public function getRequestHash()
  {
    return $this->requestHash;
  }
  
  public function setRequestPackageName($requestPackageName)
  {
    $this->requestPackageName = $requestPackageName;
  }
  
  public function getRequestPackageName()
  {
    return $this->requestPackageName;
  }
  
  public function setRequestTime($requestTime)
  {
    $this->requestTime = $requestTime;
  }
  
  public function getRequestTime()
  {
    return $this->requestTime;
  }
}


class_alias(PcRequestDetails::class, 'Google_Service_PlayIntegrity_PcRequestDetails');
