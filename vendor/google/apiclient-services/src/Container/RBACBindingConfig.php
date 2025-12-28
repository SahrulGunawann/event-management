<?php


namespace Google\Service\Container;

class RBACBindingConfig extends \Google\Model
{
  
  public $enableInsecureBindingSystemAuthenticated;
  
  public $enableInsecureBindingSystemUnauthenticated;

  
  public function setEnableInsecureBindingSystemAuthenticated($enableInsecureBindingSystemAuthenticated)
  {
    $this->enableInsecureBindingSystemAuthenticated = $enableInsecureBindingSystemAuthenticated;
  }
  
  public function getEnableInsecureBindingSystemAuthenticated()
  {
    return $this->enableInsecureBindingSystemAuthenticated;
  }
  
  public function setEnableInsecureBindingSystemUnauthenticated($enableInsecureBindingSystemUnauthenticated)
  {
    $this->enableInsecureBindingSystemUnauthenticated = $enableInsecureBindingSystemUnauthenticated;
  }
  
  public function getEnableInsecureBindingSystemUnauthenticated()
  {
    return $this->enableInsecureBindingSystemUnauthenticated;
  }
}


class_alias(RBACBindingConfig::class, 'Google_Service_Container_RBACBindingConfig');
