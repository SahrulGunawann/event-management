<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1SecurityGateway extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_DOWN = 'DOWN';
  
  public const STATE_ERROR = 'ERROR';
  protected $collection_key = 'externalIps';
  
  public $createTime;
  
  public $delegatingServiceAccount;
  
  public $displayName;
  
  public $externalIps;
  protected $hubsType = GoogleCloudBeyondcorpSecuritygatewaysV1Hub::class;
  protected $hubsDataType = 'map';
  
  public $name;
  protected $proxyProtocolConfigType = GoogleCloudBeyondcorpSecuritygatewaysV1ProxyProtocolConfig::class;
  protected $proxyProtocolConfigDataType = '';
  protected $serviceDiscoveryType = GoogleCloudBeyondcorpSecuritygatewaysV1ServiceDiscovery::class;
  protected $serviceDiscoveryDataType = '';
  
  public $state;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDelegatingServiceAccount($delegatingServiceAccount)
  {
    $this->delegatingServiceAccount = $delegatingServiceAccount;
  }
  
  public function getDelegatingServiceAccount()
  {
    return $this->delegatingServiceAccount;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExternalIps($externalIps)
  {
    $this->externalIps = $externalIps;
  }
  
  public function getExternalIps()
  {
    return $this->externalIps;
  }
  
  public function setHubs($hubs)
  {
    $this->hubs = $hubs;
  }
  
  public function getHubs()
  {
    return $this->hubs;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProxyProtocolConfig(GoogleCloudBeyondcorpSecuritygatewaysV1ProxyProtocolConfig $proxyProtocolConfig)
  {
    $this->proxyProtocolConfig = $proxyProtocolConfig;
  }
  
  public function getProxyProtocolConfig()
  {
    return $this->proxyProtocolConfig;
  }
  
  public function setServiceDiscovery(GoogleCloudBeyondcorpSecuritygatewaysV1ServiceDiscovery $serviceDiscovery)
  {
    $this->serviceDiscovery = $serviceDiscovery;
  }
  
  public function getServiceDiscovery()
  {
    return $this->serviceDiscovery;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1SecurityGateway::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1SecurityGateway');
