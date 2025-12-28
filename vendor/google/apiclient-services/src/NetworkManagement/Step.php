<?php


namespace Google\Service\NetworkManagement;

class Step extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_START_FROM_INSTANCE = 'START_FROM_INSTANCE';
  
  public const STATE_START_FROM_INTERNET = 'START_FROM_INTERNET';
  
  public const STATE_START_FROM_GOOGLE_SERVICE = 'START_FROM_GOOGLE_SERVICE';
  
  public const STATE_START_FROM_PRIVATE_NETWORK = 'START_FROM_PRIVATE_NETWORK';
  
  public const STATE_START_FROM_GKE_MASTER = 'START_FROM_GKE_MASTER';
  
  public const STATE_START_FROM_CLOUD_SQL_INSTANCE = 'START_FROM_CLOUD_SQL_INSTANCE';
  
  public const STATE_START_FROM_REDIS_INSTANCE = 'START_FROM_REDIS_INSTANCE';
  
  public const STATE_START_FROM_REDIS_CLUSTER = 'START_FROM_REDIS_CLUSTER';
  
  public const STATE_START_FROM_CLOUD_FUNCTION = 'START_FROM_CLOUD_FUNCTION';
  
  public const STATE_START_FROM_APP_ENGINE_VERSION = 'START_FROM_APP_ENGINE_VERSION';
  
  public const STATE_START_FROM_CLOUD_RUN_REVISION = 'START_FROM_CLOUD_RUN_REVISION';
  
  public const STATE_START_FROM_STORAGE_BUCKET = 'START_FROM_STORAGE_BUCKET';
  
  public const STATE_START_FROM_PSC_PUBLISHED_SERVICE = 'START_FROM_PSC_PUBLISHED_SERVICE';
  
  public const STATE_START_FROM_SERVERLESS_NEG = 'START_FROM_SERVERLESS_NEG';
  
  public const STATE_APPLY_INGRESS_FIREWALL_RULE = 'APPLY_INGRESS_FIREWALL_RULE';
  
  public const STATE_APPLY_EGRESS_FIREWALL_RULE = 'APPLY_EGRESS_FIREWALL_RULE';
  
  public const STATE_APPLY_ROUTE = 'APPLY_ROUTE';
  
  public const STATE_APPLY_FORWARDING_RULE = 'APPLY_FORWARDING_RULE';
  
  public const STATE_ANALYZE_LOAD_BALANCER_BACKEND = 'ANALYZE_LOAD_BALANCER_BACKEND';
  
  public const STATE_SPOOFING_APPROVED = 'SPOOFING_APPROVED';
  
  public const STATE_ARRIVE_AT_INSTANCE = 'ARRIVE_AT_INSTANCE';
  
  public const STATE_ARRIVE_AT_INTERNAL_LOAD_BALANCER = 'ARRIVE_AT_INTERNAL_LOAD_BALANCER';
  
  public const STATE_ARRIVE_AT_EXTERNAL_LOAD_BALANCER = 'ARRIVE_AT_EXTERNAL_LOAD_BALANCER';
  
  public const STATE_ARRIVE_AT_HYBRID_SUBNET = 'ARRIVE_AT_HYBRID_SUBNET';
  
  public const STATE_ARRIVE_AT_VPN_GATEWAY = 'ARRIVE_AT_VPN_GATEWAY';
  
  public const STATE_ARRIVE_AT_VPN_TUNNEL = 'ARRIVE_AT_VPN_TUNNEL';
  
  public const STATE_ARRIVE_AT_INTERCONNECT_ATTACHMENT = 'ARRIVE_AT_INTERCONNECT_ATTACHMENT';
  
  public const STATE_ARRIVE_AT_VPC_CONNECTOR = 'ARRIVE_AT_VPC_CONNECTOR';
  
  public const STATE_DIRECT_VPC_EGRESS_CONNECTION = 'DIRECT_VPC_EGRESS_CONNECTION';
  
  public const STATE_SERVERLESS_EXTERNAL_CONNECTION = 'SERVERLESS_EXTERNAL_CONNECTION';
  
  public const STATE_NAT = 'NAT';
  
  public const STATE_PROXY_CONNECTION = 'PROXY_CONNECTION';
  
  public const STATE_DELIVER = 'DELIVER';
  
  public const STATE_DROP = 'DROP';
  
  public const STATE_FORWARD = 'FORWARD';
  
  public const STATE_ABORT = 'ABORT';
  
  public const STATE_VIEWER_PERMISSION_MISSING = 'VIEWER_PERMISSION_MISSING';
  protected $abortType = AbortInfo::class;
  protected $abortDataType = '';
  protected $appEngineVersionType = AppEngineVersionInfo::class;
  protected $appEngineVersionDataType = '';
  
  public $causesDrop;
  protected $cloudFunctionType = CloudFunctionInfo::class;
  protected $cloudFunctionDataType = '';
  protected $cloudRunRevisionType = CloudRunRevisionInfo::class;
  protected $cloudRunRevisionDataType = '';
  protected $cloudSqlInstanceType = CloudSQLInstanceInfo::class;
  protected $cloudSqlInstanceDataType = '';
  protected $deliverType = DeliverInfo::class;
  protected $deliverDataType = '';
  
  public $description;
  protected $directVpcEgressConnectionType = DirectVpcEgressConnectionInfo::class;
  protected $directVpcEgressConnectionDataType = '';
  protected $dropType = DropInfo::class;
  protected $dropDataType = '';
  protected $endpointType = EndpointInfo::class;
  protected $endpointDataType = '';
  protected $firewallType = FirewallInfo::class;
  protected $firewallDataType = '';
  protected $forwardType = ForwardInfo::class;
  protected $forwardDataType = '';
  protected $forwardingRuleType = ForwardingRuleInfo::class;
  protected $forwardingRuleDataType = '';
  protected $gkeMasterType = GKEMasterInfo::class;
  protected $gkeMasterDataType = '';
  protected $googleServiceType = GoogleServiceInfo::class;
  protected $googleServiceDataType = '';
  protected $hybridSubnetType = HybridSubnetInfo::class;
  protected $hybridSubnetDataType = '';
  protected $instanceType = InstanceInfo::class;
  protected $instanceDataType = '';
  protected $interconnectAttachmentType = InterconnectAttachmentInfo::class;
  protected $interconnectAttachmentDataType = '';
  protected $loadBalancerType = LoadBalancerInfo::class;
  protected $loadBalancerDataType = '';
  protected $loadBalancerBackendInfoType = LoadBalancerBackendInfo::class;
  protected $loadBalancerBackendInfoDataType = '';
  protected $natType = NatInfo::class;
  protected $natDataType = '';
  protected $networkType = NetworkInfo::class;
  protected $networkDataType = '';
  
  public $projectId;
  protected $proxyConnectionType = ProxyConnectionInfo::class;
  protected $proxyConnectionDataType = '';
  protected $redisClusterType = RedisClusterInfo::class;
  protected $redisClusterDataType = '';
  protected $redisInstanceType = RedisInstanceInfo::class;
  protected $redisInstanceDataType = '';
  protected $routeType = RouteInfo::class;
  protected $routeDataType = '';
  protected $serverlessExternalConnectionType = ServerlessExternalConnectionInfo::class;
  protected $serverlessExternalConnectionDataType = '';
  protected $serverlessNegType = ServerlessNegInfo::class;
  protected $serverlessNegDataType = '';
  
  public $state;
  protected $storageBucketType = StorageBucketInfo::class;
  protected $storageBucketDataType = '';
  protected $vpcConnectorType = VpcConnectorInfo::class;
  protected $vpcConnectorDataType = '';
  protected $vpnGatewayType = VpnGatewayInfo::class;
  protected $vpnGatewayDataType = '';
  protected $vpnTunnelType = VpnTunnelInfo::class;
  protected $vpnTunnelDataType = '';

  
  public function setAbort(AbortInfo $abort)
  {
    $this->abort = $abort;
  }
  
  public function getAbort()
  {
    return $this->abort;
  }
  
  public function setAppEngineVersion(AppEngineVersionInfo $appEngineVersion)
  {
    $this->appEngineVersion = $appEngineVersion;
  }
  
  public function getAppEngineVersion()
  {
    return $this->appEngineVersion;
  }
  
  public function setCausesDrop($causesDrop)
  {
    $this->causesDrop = $causesDrop;
  }
  
  public function getCausesDrop()
  {
    return $this->causesDrop;
  }
  
  public function setCloudFunction(CloudFunctionInfo $cloudFunction)
  {
    $this->cloudFunction = $cloudFunction;
  }
  
  public function getCloudFunction()
  {
    return $this->cloudFunction;
  }
  
  public function setCloudRunRevision(CloudRunRevisionInfo $cloudRunRevision)
  {
    $this->cloudRunRevision = $cloudRunRevision;
  }
  
  public function getCloudRunRevision()
  {
    return $this->cloudRunRevision;
  }
  
  public function setCloudSqlInstance(CloudSQLInstanceInfo $cloudSqlInstance)
  {
    $this->cloudSqlInstance = $cloudSqlInstance;
  }
  
  public function getCloudSqlInstance()
  {
    return $this->cloudSqlInstance;
  }
  
  public function setDeliver(DeliverInfo $deliver)
  {
    $this->deliver = $deliver;
  }
  
  public function getDeliver()
  {
    return $this->deliver;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDirectVpcEgressConnection(DirectVpcEgressConnectionInfo $directVpcEgressConnection)
  {
    $this->directVpcEgressConnection = $directVpcEgressConnection;
  }
  
  public function getDirectVpcEgressConnection()
  {
    return $this->directVpcEgressConnection;
  }
  
  public function setDrop(DropInfo $drop)
  {
    $this->drop = $drop;
  }
  
  public function getDrop()
  {
    return $this->drop;
  }
  
  public function setEndpoint(EndpointInfo $endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setFirewall(FirewallInfo $firewall)
  {
    $this->firewall = $firewall;
  }
  
  public function getFirewall()
  {
    return $this->firewall;
  }
  
  public function setForward(ForwardInfo $forward)
  {
    $this->forward = $forward;
  }
  
  public function getForward()
  {
    return $this->forward;
  }
  
  public function setForwardingRule(ForwardingRuleInfo $forwardingRule)
  {
    $this->forwardingRule = $forwardingRule;
  }
  
  public function getForwardingRule()
  {
    return $this->forwardingRule;
  }
  
  public function setGkeMaster(GKEMasterInfo $gkeMaster)
  {
    $this->gkeMaster = $gkeMaster;
  }
  
  public function getGkeMaster()
  {
    return $this->gkeMaster;
  }
  
  public function setGoogleService(GoogleServiceInfo $googleService)
  {
    $this->googleService = $googleService;
  }
  
  public function getGoogleService()
  {
    return $this->googleService;
  }
  
  public function setHybridSubnet(HybridSubnetInfo $hybridSubnet)
  {
    $this->hybridSubnet = $hybridSubnet;
  }
  
  public function getHybridSubnet()
  {
    return $this->hybridSubnet;
  }
  
  public function setInstance(InstanceInfo $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setInterconnectAttachment(InterconnectAttachmentInfo $interconnectAttachment)
  {
    $this->interconnectAttachment = $interconnectAttachment;
  }
  
  public function getInterconnectAttachment()
  {
    return $this->interconnectAttachment;
  }
  
  public function setLoadBalancer(LoadBalancerInfo $loadBalancer)
  {
    $this->loadBalancer = $loadBalancer;
  }
  
  public function getLoadBalancer()
  {
    return $this->loadBalancer;
  }
  
  public function setLoadBalancerBackendInfo(LoadBalancerBackendInfo $loadBalancerBackendInfo)
  {
    $this->loadBalancerBackendInfo = $loadBalancerBackendInfo;
  }
  
  public function getLoadBalancerBackendInfo()
  {
    return $this->loadBalancerBackendInfo;
  }
  
  public function setNat(NatInfo $nat)
  {
    $this->nat = $nat;
  }
  
  public function getNat()
  {
    return $this->nat;
  }
  
  public function setNetwork(NetworkInfo $network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setProxyConnection(ProxyConnectionInfo $proxyConnection)
  {
    $this->proxyConnection = $proxyConnection;
  }
  
  public function getProxyConnection()
  {
    return $this->proxyConnection;
  }
  
  public function setRedisCluster(RedisClusterInfo $redisCluster)
  {
    $this->redisCluster = $redisCluster;
  }
  
  public function getRedisCluster()
  {
    return $this->redisCluster;
  }
  
  public function setRedisInstance(RedisInstanceInfo $redisInstance)
  {
    $this->redisInstance = $redisInstance;
  }
  
  public function getRedisInstance()
  {
    return $this->redisInstance;
  }
  
  public function setRoute(RouteInfo $route)
  {
    $this->route = $route;
  }
  
  public function getRoute()
  {
    return $this->route;
  }
  
  public function setServerlessExternalConnection(ServerlessExternalConnectionInfo $serverlessExternalConnection)
  {
    $this->serverlessExternalConnection = $serverlessExternalConnection;
  }
  
  public function getServerlessExternalConnection()
  {
    return $this->serverlessExternalConnection;
  }
  
  public function setServerlessNeg(ServerlessNegInfo $serverlessNeg)
  {
    $this->serverlessNeg = $serverlessNeg;
  }
  
  public function getServerlessNeg()
  {
    return $this->serverlessNeg;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStorageBucket(StorageBucketInfo $storageBucket)
  {
    $this->storageBucket = $storageBucket;
  }
  
  public function getStorageBucket()
  {
    return $this->storageBucket;
  }
  
  public function setVpcConnector(VpcConnectorInfo $vpcConnector)
  {
    $this->vpcConnector = $vpcConnector;
  }
  
  public function getVpcConnector()
  {
    return $this->vpcConnector;
  }
  
  public function setVpnGateway(VpnGatewayInfo $vpnGateway)
  {
    $this->vpnGateway = $vpnGateway;
  }
  
  public function getVpnGateway()
  {
    return $this->vpnGateway;
  }
  
  public function setVpnTunnel(VpnTunnelInfo $vpnTunnel)
  {
    $this->vpnTunnel = $vpnTunnel;
  }
  
  public function getVpnTunnel()
  {
    return $this->vpnTunnel;
  }
}


class_alias(Step::class, 'Google_Service_NetworkManagement_Step');
