<?php


namespace Google\Service\Compute;

class FirewallPolicyRuleMatcherLayer4Config extends \Google\Collection
{
  protected $collection_key = 'ports';
  
  public $ipProtocol;
  
  public $ports;

  
  public function setIpProtocol($ipProtocol)
  {
    $this->ipProtocol = $ipProtocol;
  }
  
  public function getIpProtocol()
  {
    return $this->ipProtocol;
  }
  
  public function setPorts($ports)
  {
    $this->ports = $ports;
  }
  
  public function getPorts()
  {
    return $this->ports;
  }
}


class_alias(FirewallPolicyRuleMatcherLayer4Config::class, 'Google_Service_Compute_FirewallPolicyRuleMatcherLayer4Config');
