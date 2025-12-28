<?php


namespace Google\Service\GKEOnPrem;

class BareMetalPortConfig extends \Google\Model
{
  
  public $controlPlaneLoadBalancerPort;

  
  public function setControlPlaneLoadBalancerPort($controlPlaneLoadBalancerPort)
  {
    $this->controlPlaneLoadBalancerPort = $controlPlaneLoadBalancerPort;
  }
  
  public function getControlPlaneLoadBalancerPort()
  {
    return $this->controlPlaneLoadBalancerPort;
  }
}


class_alias(BareMetalPortConfig::class, 'Google_Service_GKEOnPrem_BareMetalPortConfig');
