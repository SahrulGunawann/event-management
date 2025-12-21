<?php


namespace Google\Service\Container;

class AuthenticatorGroupsConfig extends \Google\Model
{
  
  public $enabled;
  
  public $securityGroup;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setSecurityGroup($securityGroup)
  {
    $this->securityGroup = $securityGroup;
  }
  
  public function getSecurityGroup()
  {
    return $this->securityGroup;
  }
}


class_alias(AuthenticatorGroupsConfig::class, 'Google_Service_Container_AuthenticatorGroupsConfig');
