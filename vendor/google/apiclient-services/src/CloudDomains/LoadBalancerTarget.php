<?php


namespace Google\Service\CloudDomains;

class LoadBalancerTarget extends \Google\Model
{
  public const IP_PROTOCOL_UNDEFINED = 'UNDEFINED';
  
  public const IP_PROTOCOL_TCP = 'TCP';
  
  public const IP_PROTOCOL_UDP = 'UDP';
  public const LOAD_BALANCER_TYPE_NONE = 'NONE';
  
  public const LOAD_BALANCER_TYPE_GLOBAL_L7ILB = 'GLOBAL_L7ILB';
  
  public const LOAD_BALANCER_TYPE_REGIONAL_L4ILB = 'REGIONAL_L4ILB';
  
  public const LOAD_BALANCER_TYPE_REGIONAL_L7ILB = 'REGIONAL_L7ILB';
  
  public $ipAddress;
  
  public $ipProtocol;
  
  public $loadBalancerType;
  
  public $networkUrl;
  
  public $port;
  
  public $project;
  
  public $region;

  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setIpProtocol($ipProtocol)
  {
    $this->ipProtocol = $ipProtocol;
  }
  
  public function getIpProtocol()
  {
    return $this->ipProtocol;
  }
  
  public function setLoadBalancerType($loadBalancerType)
  {
    $this->loadBalancerType = $loadBalancerType;
  }
  
  public function getLoadBalancerType()
  {
    return $this->loadBalancerType;
  }
  
  public function setNetworkUrl($networkUrl)
  {
    $this->networkUrl = $networkUrl;
  }
  
  public function getNetworkUrl()
  {
    return $this->networkUrl;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
}


class_alias(LoadBalancerTarget::class, 'Google_Service_CloudDomains_LoadBalancerTarget');
