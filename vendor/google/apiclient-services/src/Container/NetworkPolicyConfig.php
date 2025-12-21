<?php


namespace Google\Service\Container;

class NetworkPolicyConfig extends \Google\Model
{
  
  public $disabled;

  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
}


class_alias(NetworkPolicyConfig::class, 'Google_Service_Container_NetworkPolicyConfig');
