<?php


namespace Google\Service\NetworkManagement;

class ForwardInfo extends \Google\Model
{
  
  public const TARGET_TARGET_UNSPECIFIED = 'TARGET_UNSPECIFIED';
  
  public const TARGET_PEERING_VPC = 'PEERING_VPC';
  
  public const TARGET_VPN_GATEWAY = 'VPN_GATEWAY';
  
  public const TARGET_INTERCONNECT = 'INTERCONNECT';
  
  public const TARGET_GKE_MASTER = 'GKE_MASTER';
  
  public const TARGET_IMPORTED_CUSTOM_ROUTE_NEXT_HOP = 'IMPORTED_CUSTOM_ROUTE_NEXT_HOP';
  
  public const TARGET_CLOUD_SQL_INSTANCE = 'CLOUD_SQL_INSTANCE';
  
  public const TARGET_ANOTHER_PROJECT = 'ANOTHER_PROJECT';
  
  public const TARGET_NCC_HUB = 'NCC_HUB';
  
  public const TARGET_ROUTER_APPLIANCE = 'ROUTER_APPLIANCE';
  
  public const TARGET_SECURE_WEB_PROXY_GATEWAY = 'SECURE_WEB_PROXY_GATEWAY';
  
  public $ipAddress;
  
  public $resourceUri;
  
  public $target;

  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setResourceUri($resourceUri)
  {
    $this->resourceUri = $resourceUri;
  }
  
  public function getResourceUri()
  {
    return $this->resourceUri;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(ForwardInfo::class, 'Google_Service_NetworkManagement_ForwardInfo');
