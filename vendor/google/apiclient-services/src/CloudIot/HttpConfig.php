<?php


namespace Google\Service\CloudIot;

class HttpConfig extends \Google\Model
{
  
  public $httpEnabledState;

  
  public function setHttpEnabledState($httpEnabledState)
  {
    $this->httpEnabledState = $httpEnabledState;
  }
  
  public function getHttpEnabledState()
  {
    return $this->httpEnabledState;
  }
}


class_alias(HttpConfig::class, 'Google_Service_CloudIot_HttpConfig');
