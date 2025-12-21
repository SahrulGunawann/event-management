<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminPortConfig extends \Google\Model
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


class_alias(BareMetalAdminPortConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminPortConfig');
