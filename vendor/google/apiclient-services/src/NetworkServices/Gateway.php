<?php


namespace Google\Service\NetworkServices;

class Gateway extends \Google\Collection
{
  
  public const ENVOY_HEADERS_ENVOY_HEADERS_UNSPECIFIED = 'ENVOY_HEADERS_UNSPECIFIED';
  
  public const ENVOY_HEADERS_NONE = 'NONE';
  
  public const ENVOY_HEADERS_DEBUG_HEADERS = 'DEBUG_HEADERS';
  
  public const IP_VERSION_IP_VERSION_UNSPECIFIED = 'IP_VERSION_UNSPECIFIED';
  
  public const IP_VERSION_IPV4 = 'IPV4';
  
  public const IP_VERSION_IPV6 = 'IPV6';
  
  public const ROUTING_MODE_EXPLICIT_ROUTING_MODE = 'EXPLICIT_ROUTING_MODE';
  
  public const ROUTING_MODE_NEXT_HOP_ROUTING_MODE = 'NEXT_HOP_ROUTING_MODE';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_OPEN_MESH = 'OPEN_MESH';
  
  public const TYPE_SECURE_WEB_GATEWAY = 'SECURE_WEB_GATEWAY';
  protected $collection_key = 'ports';
  
  public $addresses;
  
  public $certificateUrls;
  
  public $createTime;
  
  public $description;
  
  public $envoyHeaders;
  
  public $gatewaySecurityPolicy;
  
  public $ipVersion;
  
  public $labels;
  
  public $name;
  
  public $network;
  
  public $ports;
  
  public $routingMode;
  
  public $scope;
  
  public $selfLink;
  
  public $serverTlsPolicy;
  
  public $subnetwork;
  
  public $type;
  
  public $updateTime;

  
  public function setAddresses($addresses)
  {
    $this->addresses = $addresses;
  }
  
  public function getAddresses()
  {
    return $this->addresses;
  }
  
  public function setCertificateUrls($certificateUrls)
  {
    $this->certificateUrls = $certificateUrls;
  }
  
  public function getCertificateUrls()
  {
    return $this->certificateUrls;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnvoyHeaders($envoyHeaders)
  {
    $this->envoyHeaders = $envoyHeaders;
  }
  
  public function getEnvoyHeaders()
  {
    return $this->envoyHeaders;
  }
  
  public function setGatewaySecurityPolicy($gatewaySecurityPolicy)
  {
    $this->gatewaySecurityPolicy = $gatewaySecurityPolicy;
  }
  
  public function getGatewaySecurityPolicy()
  {
    return $this->gatewaySecurityPolicy;
  }
  
  public function setIpVersion($ipVersion)
  {
    $this->ipVersion = $ipVersion;
  }
  
  public function getIpVersion()
  {
    return $this->ipVersion;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setPorts($ports)
  {
    $this->ports = $ports;
  }
  
  public function getPorts()
  {
    return $this->ports;
  }
  
  public function setRoutingMode($routingMode)
  {
    $this->routingMode = $routingMode;
  }
  
  public function getRoutingMode()
  {
    return $this->routingMode;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setServerTlsPolicy($serverTlsPolicy)
  {
    $this->serverTlsPolicy = $serverTlsPolicy;
  }
  
  public function getServerTlsPolicy()
  {
    return $this->serverTlsPolicy;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Gateway::class, 'Google_Service_NetworkServices_Gateway');
