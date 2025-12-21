<?php


namespace Google\Service\NetworkServices;

class EndpointPolicy extends \Google\Model
{
  
  public const TYPE_ENDPOINT_POLICY_TYPE_UNSPECIFIED = 'ENDPOINT_POLICY_TYPE_UNSPECIFIED';
  
  public const TYPE_SIDECAR_PROXY = 'SIDECAR_PROXY';
  
  public const TYPE_GRPC_SERVER = 'GRPC_SERVER';
  
  public $authorizationPolicy;
  
  public $clientTlsPolicy;
  
  public $createTime;
  
  public $description;
  protected $endpointMatcherType = EndpointMatcher::class;
  protected $endpointMatcherDataType = '';
  
  public $labels;
  
  public $name;
  
  public $serverTlsPolicy;
  protected $trafficPortSelectorType = TrafficPortSelector::class;
  protected $trafficPortSelectorDataType = '';
  
  public $type;
  
  public $updateTime;

  
  public function setAuthorizationPolicy($authorizationPolicy)
  {
    $this->authorizationPolicy = $authorizationPolicy;
  }
  
  public function getAuthorizationPolicy()
  {
    return $this->authorizationPolicy;
  }
  
  public function setClientTlsPolicy($clientTlsPolicy)
  {
    $this->clientTlsPolicy = $clientTlsPolicy;
  }
  
  public function getClientTlsPolicy()
  {
    return $this->clientTlsPolicy;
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
  
  public function setEndpointMatcher(EndpointMatcher $endpointMatcher)
  {
    $this->endpointMatcher = $endpointMatcher;
  }
  
  public function getEndpointMatcher()
  {
    return $this->endpointMatcher;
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
  
  public function setServerTlsPolicy($serverTlsPolicy)
  {
    $this->serverTlsPolicy = $serverTlsPolicy;
  }
  
  public function getServerTlsPolicy()
  {
    return $this->serverTlsPolicy;
  }
  
  public function setTrafficPortSelector(TrafficPortSelector $trafficPortSelector)
  {
    $this->trafficPortSelector = $trafficPortSelector;
  }
  
  public function getTrafficPortSelector()
  {
    return $this->trafficPortSelector;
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


class_alias(EndpointPolicy::class, 'Google_Service_NetworkServices_EndpointPolicy');
