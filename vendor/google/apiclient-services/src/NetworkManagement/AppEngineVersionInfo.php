<?php


namespace Google\Service\NetworkManagement;

class AppEngineVersionInfo extends \Google\Model
{
  
  public $displayName;
  
  public $environment;
  
  public $runtime;
  
  public $uri;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setRuntime($runtime)
  {
    $this->runtime = $runtime;
  }
  
  public function getRuntime()
  {
    return $this->runtime;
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


class_alias(AppEngineVersionInfo::class, 'Google_Service_NetworkManagement_AppEngineVersionInfo');
