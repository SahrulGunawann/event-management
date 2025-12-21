<?php


namespace Google\Service\CloudFunctions;

class HttpsTrigger extends \Google\Model
{
  
  public $securityLevel;
  
  public $url;

  
  public function setSecurityLevel($securityLevel)
  {
    $this->securityLevel = $securityLevel;
  }
  
  public function getSecurityLevel()
  {
    return $this->securityLevel;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(HttpsTrigger::class, 'Google_Service_CloudFunctions_HttpsTrigger');
