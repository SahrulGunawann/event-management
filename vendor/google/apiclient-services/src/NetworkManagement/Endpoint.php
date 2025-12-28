<?php


namespace Google\Service\NetworkManagement;

class Endpoint extends \Google\Model
{
  
  public const FORWARDING_RULE_TARGET_FORWARDING_RULE_TARGET_UNSPECIFIED = 'FORWARDING_RULE_TARGET_UNSPECIFIED';
  
  public const FORWARDING_RULE_TARGET_INSTANCE = 'INSTANCE';
  
  public const FORWARDING_RULE_TARGET_LOAD_BALANCER = 'LOAD_BALANCER';
  
  public const FORWARDING_RULE_TARGET_VPN_GATEWAY = 'VPN_GATEWAY';
  
  public const FORWARDING_RULE_TARGET_PSC = 'PSC';
  
  public const LOAD_BALANCER_TYPE_LOAD_BALANCER_TYPE_UNSPECIFIED = 'LOAD_BALANCER_TYPE_UNSPECIFIED';
  
  public const LOAD_BALANCER_TYPE_HTTPS_ADVANCED_LOAD_BALANCER = 'HTTPS_ADVANCED_LOAD_BALANCER';
  
  public const LOAD_BALANCER_TYPE_HTTPS_LOAD_BALANCER = 'HTTPS_LOAD_BALANCER';
  
  public const LOAD_BALANCER_TYPE_REGIONAL_HTTPS_LOAD_BALANCER = 'REGIONAL_HTTPS_LOAD_BALANCER';
  
  public const LOAD_BALANCER_TYPE_INTERNAL_HTTPS_LOAD_BALANCER = 'INTERNAL_HTTPS_LOAD_BALANCER';
  
  public const LOAD_BALANCER_TYPE_SSL_PROXY_LOAD_BALANCER = 'SSL_PROXY_LOAD_BALANCER';
  
  public const LOAD_BALANCER_TYPE_TCP_PROXY_LOAD_BALANCER = 'TCP_PROXY_LOAD_BALANCER';
  
  public const LOAD_BALANCER_TYPE_INTERNAL_TCP_PROXY_LOAD_BALANCER = 'INTERNAL_TCP_PROXY_LOAD_BALANCER';
  
  public const LOAD_BALANCER_TYPE_NETWORK_LOAD_BALANCER = 'NETWORK_LOAD_BALANCER';
  
  public const LOAD_BALANCER_TYPE_LEGACY_NETWORK_LOAD_BALANCER = 'LEGACY_NETWORK_LOAD_BALANCER';
  
  public const LOAD_BALANCER_TYPE_TCP_UDP_INTERNAL_LOAD_BALANCER = 'TCP_UDP_INTERNAL_LOAD_BALANCER';
  
  public const NETWORK_TYPE_NETWORK_TYPE_UNSPECIFIED = 'NETWORK_TYPE_UNSPECIFIED';
  
  public const NETWORK_TYPE_GCP_NETWORK = 'GCP_NETWORK';
  
  public const NETWORK_TYPE_NON_GCP_NETWORK = 'NON_GCP_NETWORK';
  protected $appEngineVersionType = AppEngineVersionEndpoint::class;
  protected $appEngineVersionDataType = '';
  protected $cloudFunctionType = CloudFunctionEndpoint::class;
  protected $cloudFunctionDataType = '';
  protected $cloudRunRevisionType = CloudRunRevisionEndpoint::class;
  protected $cloudRunRevisionDataType = '';
  
  public $cloudSqlInstance;
  
  public $forwardingRule;
  
  public $forwardingRuleTarget;
  
  public $fqdn;
  
  public $gkeMasterCluster;
  
  public $instance;
  
  public $ipAddress;
  
  public $loadBalancerId;
  
  public $loadBalancerType;
  
  public $network;
  
  public $networkType;
  
  public $port;
  
  public $projectId;
  
  public $redisCluster;
  
  public $redisInstance;

  
  public function setAppEngineVersion(AppEngineVersionEndpoint $appEngineVersion)
  {
    $this->appEngineVersion = $appEngineVersion;
  }
  
  public function getAppEngineVersion()
  {
    return $this->appEngineVersion;
  }
  
  public function setCloudFunction(CloudFunctionEndpoint $cloudFunction)
  {
    $this->cloudFunction = $cloudFunction;
  }
  
  public function getCloudFunction()
  {
    return $this->cloudFunction;
  }
  
  public function setCloudRunRevision(CloudRunRevisionEndpoint $cloudRunRevision)
  {
    $this->cloudRunRevision = $cloudRunRevision;
  }
  
  public function getCloudRunRevision()
  {
    return $this->cloudRunRevision;
  }
  
  public function setCloudSqlInstance($cloudSqlInstance)
  {
    $this->cloudSqlInstance = $cloudSqlInstance;
  }
  
  public function getCloudSqlInstance()
  {
    return $this->cloudSqlInstance;
  }
  
  public function setForwardingRule($forwardingRule)
  {
    $this->forwardingRule = $forwardingRule;
  }
  
  public function getForwardingRule()
  {
    return $this->forwardingRule;
  }
  
  public function setForwardingRuleTarget($forwardingRuleTarget)
  {
    $this->forwardingRuleTarget = $forwardingRuleTarget;
  }
  
  public function getForwardingRuleTarget()
  {
    return $this->forwardingRuleTarget;
  }
  
  public function setFqdn($fqdn)
  {
    $this->fqdn = $fqdn;
  }
  
  public function getFqdn()
  {
    return $this->fqdn;
  }
  
  public function setGkeMasterCluster($gkeMasterCluster)
  {
    $this->gkeMasterCluster = $gkeMasterCluster;
  }
  
  public function getGkeMasterCluster()
  {
    return $this->gkeMasterCluster;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setLoadBalancerId($loadBalancerId)
  {
    $this->loadBalancerId = $loadBalancerId;
  }
  
  public function getLoadBalancerId()
  {
    return $this->loadBalancerId;
  }
  
  public function setLoadBalancerType($loadBalancerType)
  {
    $this->loadBalancerType = $loadBalancerType;
  }
  
  public function getLoadBalancerType()
  {
    return $this->loadBalancerType;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setNetworkType($networkType)
  {
    $this->networkType = $networkType;
  }
  
  public function getNetworkType()
  {
    return $this->networkType;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setRedisCluster($redisCluster)
  {
    $this->redisCluster = $redisCluster;
  }
  
  public function getRedisCluster()
  {
    return $this->redisCluster;
  }
  
  public function setRedisInstance($redisInstance)
  {
    $this->redisInstance = $redisInstance;
  }
  
  public function getRedisInstance()
  {
    return $this->redisInstance;
  }
}


class_alias(Endpoint::class, 'Google_Service_NetworkManagement_Endpoint');
