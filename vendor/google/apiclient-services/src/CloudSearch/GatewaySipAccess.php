<?php


namespace Google\Service\CloudSearch;

class GatewaySipAccess extends \Google\Model
{
  
  public $sipAccessCode;
  
  public $uri;

  
  public function setSipAccessCode($sipAccessCode)
  {
    $this->sipAccessCode = $sipAccessCode;
  }
  
  public function getSipAccessCode()
  {
    return $this->sipAccessCode;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GatewaySipAccess::class, 'Google_Service_CloudSearch_GatewaySipAccess');
