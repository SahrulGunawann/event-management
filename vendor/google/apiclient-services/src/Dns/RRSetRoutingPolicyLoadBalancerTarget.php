<?php


namespace Google\Service\Dns;

class RRSetRoutingPolicyLoadBalancerTarget extends \Google\Model
{
  public const IP_PROTOCOL_undefined = 'undefined';
  
  public const IP_PROTOCOL_tcp = 'tcp';
  
  public const IP_PROTOCOL_udp = 'udp';
  public const LOAD_BALANCER_TYPE_none = 'none';
  
  public const LOAD_BALANCER_TYPE_globalL7ilb = 'globalL7ilb';
  
  public const LOAD_BALANCER_TYPE_regionalL4ilb = 'regionalL4ilb';
  
  public const LOAD_BALANCER_TYPE_regionalL7ilb = 'regionalL7ilb';
  
  public $ipAddress;
  
  public $ipProtocol;
  
  public $kind;
  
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
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(RRSetRoutingPolicyLoadBalancerTarget::class, 'Google_Service_Dns_RRSetRoutingPolicyLoadBalancerTarget');
