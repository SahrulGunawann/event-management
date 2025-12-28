<?php


namespace Google\Service\CloudIAP;

class IdentityAwareProxyClient extends \Google\Model
{
  
  public $displayName;
  
  public $name;
  
  public $secret;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSecret($secret)
  {
    $this->secret = $secret;
  }
  
  public function getSecret()
  {
    return $this->secret;
  }
}


class_alias(IdentityAwareProxyClient::class, 'Google_Service_CloudIAP_IdentityAwareProxyClient');
