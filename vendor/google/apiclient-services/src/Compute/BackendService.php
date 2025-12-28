<?php


namespace Google\Service\Compute;

class BackendService extends \Google\Collection
{
  
  public const COMPRESSION_MODE_AUTOMATIC = 'AUTOMATIC';
  
  public const COMPRESSION_MODE_DISABLED = 'DISABLED';
  public const EXTERNAL_MANAGED_MIGRATION_STATE_PREPARE = 'PREPARE';
  public const EXTERNAL_MANAGED_MIGRATION_STATE_TEST_ALL_TRAFFIC = 'TEST_ALL_TRAFFIC';
  public const EXTERNAL_MANAGED_MIGRATION_STATE_TEST_BY_PERCENTAGE = 'TEST_BY_PERCENTAGE';
  
  public const IP_ADDRESS_SELECTION_POLICY_IPV4_ONLY = 'IPV4_ONLY';
  
  public const IP_ADDRESS_SELECTION_POLICY_IPV6_ONLY = 'IPV6_ONLY';
  
  public const IP_ADDRESS_SELECTION_POLICY_IP_ADDRESS_SELECTION_POLICY_UNSPECIFIED = 'IP_ADDRESS_SELECTION_POLICY_UNSPECIFIED';
  
  public const IP_ADDRESS_SELECTION_POLICY_PREFER_IPV6 = 'PREFER_IPV6';
  
  public const LOAD_BALANCING_SCHEME_EXTERNAL = 'EXTERNAL';
  
  public const LOAD_BALANCING_SCHEME_EXTERNAL_MANAGED = 'EXTERNAL_MANAGED';
  
  public const LOAD_BALANCING_SCHEME_INTERNAL = 'INTERNAL';
  
  public const LOAD_BALANCING_SCHEME_INTERNAL_MANAGED = 'INTERNAL_MANAGED';
  
  public const LOAD_BALANCING_SCHEME_INTERNAL_SELF_MANAGED = 'INTERNAL_SELF_MANAGED';
  public const LOAD_BALANCING_SCHEME_INVALID_LOAD_BALANCING_SCHEME = 'INVALID_LOAD_BALANCING_SCHEME';
  public const LOCALITY_LB_POLICY_INVALID_LB_POLICY = 'INVALID_LB_POLICY';
  
  public const LOCALITY_LB_POLICY_LEAST_REQUEST = 'LEAST_REQUEST';
  
  public const LOCALITY_LB_POLICY_MAGLEV = 'MAGLEV';
  
  public const LOCALITY_LB_POLICY_ORIGINAL_DESTINATION = 'ORIGINAL_DESTINATION';
  
  public const LOCALITY_LB_POLICY_RANDOM = 'RANDOM';
  
  public const LOCALITY_LB_POLICY_RING_HASH = 'RING_HASH';
  
  public const LOCALITY_LB_POLICY_ROUND_ROBIN = 'ROUND_ROBIN';
  
  public const LOCALITY_LB_POLICY_WEIGHTED_GCP_RENDEZVOUS = 'WEIGHTED_GCP_RENDEZVOUS';
  
  public const LOCALITY_LB_POLICY_WEIGHTED_MAGLEV = 'WEIGHTED_MAGLEV';
  
  public const LOCALITY_LB_POLICY_WEIGHTED_ROUND_ROBIN = 'WEIGHTED_ROUND_ROBIN';
  
  public const PROTOCOL_GRPC = 'GRPC';
  
  public const PROTOCOL_H2C = 'H2C';
  public const PROTOCOL_HTTP = 'HTTP';
  
  public const PROTOCOL_HTTP2 = 'HTTP2';
  public const PROTOCOL_HTTPS = 'HTTPS';
  
  public const PROTOCOL_SSL = 'SSL';
  
  public const PROTOCOL_TCP = 'TCP';
  
  public const PROTOCOL_UDP = 'UDP';
  
  public const PROTOCOL_UNSPECIFIED = 'UNSPECIFIED';
  
  public const SESSION_AFFINITY_CLIENT_IP = 'CLIENT_IP';
  
  public const SESSION_AFFINITY_CLIENT_IP_NO_DESTINATION = 'CLIENT_IP_NO_DESTINATION';
  
  public const SESSION_AFFINITY_CLIENT_IP_PORT_PROTO = 'CLIENT_IP_PORT_PROTO';
  
  public const SESSION_AFFINITY_CLIENT_IP_PROTO = 'CLIENT_IP_PROTO';
  
  public const SESSION_AFFINITY_GENERATED_COOKIE = 'GENERATED_COOKIE';
  
  public const SESSION_AFFINITY_HEADER_FIELD = 'HEADER_FIELD';
  
  public const SESSION_AFFINITY_HTTP_COOKIE = 'HTTP_COOKIE';
  
  public const SESSION_AFFINITY_NONE = 'NONE';
  
  public const SESSION_AFFINITY_STRONG_COOKIE_AFFINITY = 'STRONG_COOKIE_AFFINITY';
  protected $collection_key = 'usedBy';
  
  public $affinityCookieTtlSec;
  protected $backendsType = Backend::class;
  protected $backendsDataType = 'array';
  protected $cdnPolicyType = BackendServiceCdnPolicy::class;
  protected $cdnPolicyDataType = '';
  protected $circuitBreakersType = CircuitBreakers::class;
  protected $circuitBreakersDataType = '';
  
  public $compressionMode;
  protected $connectionDrainingType = ConnectionDraining::class;
  protected $connectionDrainingDataType = '';
  protected $connectionTrackingPolicyType = BackendServiceConnectionTrackingPolicy::class;
  protected $connectionTrackingPolicyDataType = '';
  protected $consistentHashType = ConsistentHashLoadBalancerSettings::class;
  protected $consistentHashDataType = '';
  
  public $creationTimestamp;
  protected $customMetricsType = BackendServiceCustomMetric::class;
  protected $customMetricsDataType = 'array';
  
  public $customRequestHeaders;
  
  public $customResponseHeaders;
  
  public $description;
  
  public $edgeSecurityPolicy;
  
  public $enableCDN;
  
  public $externalManagedMigrationState;
  
  public $externalManagedMigrationTestingPercentage;
  protected $failoverPolicyType = BackendServiceFailoverPolicy::class;
  protected $failoverPolicyDataType = '';
  
  public $fingerprint;
  protected $haPolicyType = BackendServiceHAPolicy::class;
  protected $haPolicyDataType = '';
  
  public $healthChecks;
  protected $iapType = BackendServiceIAP::class;
  protected $iapDataType = '';
  
  public $id;
  
  public $ipAddressSelectionPolicy;
  
  public $kind;
  
  public $loadBalancingScheme;
  protected $localityLbPoliciesType = BackendServiceLocalityLoadBalancingPolicyConfig::class;
  protected $localityLbPoliciesDataType = 'array';
  
  public $localityLbPolicy;
  protected $logConfigType = BackendServiceLogConfig::class;
  protected $logConfigDataType = '';
  protected $maxStreamDurationType = Duration::class;
  protected $maxStreamDurationDataType = '';
  
  public $metadatas;
  
  public $name;
  
  public $network;
  protected $outlierDetectionType = OutlierDetection::class;
  protected $outlierDetectionDataType = '';
  protected $paramsType = BackendServiceParams::class;
  protected $paramsDataType = '';
  
  public $port;
  
  public $portName;
  
  public $protocol;
  
  public $region;
  
  public $securityPolicy;
  protected $securitySettingsType = SecuritySettings::class;
  protected $securitySettingsDataType = '';
  
  public $selfLink;
  
  public $serviceBindings;
  
  public $serviceLbPolicy;
  
  public $sessionAffinity;
  protected $strongSessionAffinityCookieType = BackendServiceHttpCookie::class;
  protected $strongSessionAffinityCookieDataType = '';
  protected $subsettingType = Subsetting::class;
  protected $subsettingDataType = '';
  
  public $timeoutSec;
  protected $tlsSettingsType = BackendServiceTlsSettings::class;
  protected $tlsSettingsDataType = '';
  protected $usedByType = BackendServiceUsedBy::class;
  protected $usedByDataType = 'array';

  
  public function setAffinityCookieTtlSec($affinityCookieTtlSec)
  {
    $this->affinityCookieTtlSec = $affinityCookieTtlSec;
  }
  
  public function getAffinityCookieTtlSec()
  {
    return $this->affinityCookieTtlSec;
  }
  
  public function setBackends($backends)
  {
    $this->backends = $backends;
  }
  
  public function getBackends()
  {
    return $this->backends;
  }
  
  public function setCdnPolicy(BackendServiceCdnPolicy $cdnPolicy)
  {
    $this->cdnPolicy = $cdnPolicy;
  }
  
  public function getCdnPolicy()
  {
    return $this->cdnPolicy;
  }
  
  public function setCircuitBreakers(CircuitBreakers $circuitBreakers)
  {
    $this->circuitBreakers = $circuitBreakers;
  }
  
  public function getCircuitBreakers()
  {
    return $this->circuitBreakers;
  }
  
  public function setCompressionMode($compressionMode)
  {
    $this->compressionMode = $compressionMode;
  }
  
  public function getCompressionMode()
  {
    return $this->compressionMode;
  }
  
  public function setConnectionDraining(ConnectionDraining $connectionDraining)
  {
    $this->connectionDraining = $connectionDraining;
  }
  
  public function getConnectionDraining()
  {
    return $this->connectionDraining;
  }
  
  public function setConnectionTrackingPolicy(BackendServiceConnectionTrackingPolicy $connectionTrackingPolicy)
  {
    $this->connectionTrackingPolicy = $connectionTrackingPolicy;
  }
  
  public function getConnectionTrackingPolicy()
  {
    return $this->connectionTrackingPolicy;
  }
  
  public function setConsistentHash(ConsistentHashLoadBalancerSettings $consistentHash)
  {
    $this->consistentHash = $consistentHash;
  }
  
  public function getConsistentHash()
  {
    return $this->consistentHash;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setCustomMetrics($customMetrics)
  {
    $this->customMetrics = $customMetrics;
  }
  
  public function getCustomMetrics()
  {
    return $this->customMetrics;
  }
  
  public function setCustomRequestHeaders($customRequestHeaders)
  {
    $this->customRequestHeaders = $customRequestHeaders;
  }
  
  public function getCustomRequestHeaders()
  {
    return $this->customRequestHeaders;
  }
  
  public function setCustomResponseHeaders($customResponseHeaders)
  {
    $this->customResponseHeaders = $customResponseHeaders;
  }
  
  public function getCustomResponseHeaders()
  {
    return $this->customResponseHeaders;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEdgeSecurityPolicy($edgeSecurityPolicy)
  {
    $this->edgeSecurityPolicy = $edgeSecurityPolicy;
  }
  
  public function getEdgeSecurityPolicy()
  {
    return $this->edgeSecurityPolicy;
  }
  
  public function setEnableCDN($enableCDN)
  {
    $this->enableCDN = $enableCDN;
  }
  
  public function getEnableCDN()
  {
    return $this->enableCDN;
  }
  
  public function setExternalManagedMigrationState($externalManagedMigrationState)
  {
    $this->externalManagedMigrationState = $externalManagedMigrationState;
  }
  
  public function getExternalManagedMigrationState()
  {
    return $this->externalManagedMigrationState;
  }
  
  public function setExternalManagedMigrationTestingPercentage($externalManagedMigrationTestingPercentage)
  {
    $this->externalManagedMigrationTestingPercentage = $externalManagedMigrationTestingPercentage;
  }
  
  public function getExternalManagedMigrationTestingPercentage()
  {
    return $this->externalManagedMigrationTestingPercentage;
  }
  
  public function setFailoverPolicy(BackendServiceFailoverPolicy $failoverPolicy)
  {
    $this->failoverPolicy = $failoverPolicy;
  }
  
  public function getFailoverPolicy()
  {
    return $this->failoverPolicy;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setHaPolicy(BackendServiceHAPolicy $haPolicy)
  {
    $this->haPolicy = $haPolicy;
  }
  
  public function getHaPolicy()
  {
    return $this->haPolicy;
  }
  
  public function setHealthChecks($healthChecks)
  {
    $this->healthChecks = $healthChecks;
  }
  
  public function getHealthChecks()
  {
    return $this->healthChecks;
  }
  
  public function setIap(BackendServiceIAP $iap)
  {
    $this->iap = $iap;
  }
  
  public function getIap()
  {
    return $this->iap;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIpAddressSelectionPolicy($ipAddressSelectionPolicy)
  {
    $this->ipAddressSelectionPolicy = $ipAddressSelectionPolicy;
  }
  
  public function getIpAddressSelectionPolicy()
  {
    return $this->ipAddressSelectionPolicy;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLoadBalancingScheme($loadBalancingScheme)
  {
    $this->loadBalancingScheme = $loadBalancingScheme;
  }
  
  public function getLoadBalancingScheme()
  {
    return $this->loadBalancingScheme;
  }
  
  public function setLocalityLbPolicies($localityLbPolicies)
  {
    $this->localityLbPolicies = $localityLbPolicies;
  }
  
  public function getLocalityLbPolicies()
  {
    return $this->localityLbPolicies;
  }
  
  public function setLocalityLbPolicy($localityLbPolicy)
  {
    $this->localityLbPolicy = $localityLbPolicy;
  }
  
  public function getLocalityLbPolicy()
  {
    return $this->localityLbPolicy;
  }
  
  public function setLogConfig(BackendServiceLogConfig $logConfig)
  {
    $this->logConfig = $logConfig;
  }
  
  public function getLogConfig()
  {
    return $this->logConfig;
  }
  
  public function setMaxStreamDuration(Duration $maxStreamDuration)
  {
    $this->maxStreamDuration = $maxStreamDuration;
  }
  
  public function getMaxStreamDuration()
  {
    return $this->maxStreamDuration;
  }
  
  public function setMetadatas($metadatas)
  {
    $this->metadatas = $metadatas;
  }
  
  public function getMetadatas()
  {
    return $this->metadatas;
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
  
  public function setOutlierDetection(OutlierDetection $outlierDetection)
  {
    $this->outlierDetection = $outlierDetection;
  }
  
  public function getOutlierDetection()
  {
    return $this->outlierDetection;
  }
  
  public function setParams(BackendServiceParams $params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setPortName($portName)
  {
    $this->portName = $portName;
  }
  
  public function getPortName()
  {
    return $this->portName;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSecurityPolicy($securityPolicy)
  {
    $this->securityPolicy = $securityPolicy;
  }
  
  public function getSecurityPolicy()
  {
    return $this->securityPolicy;
  }
  
  public function setSecuritySettings(SecuritySettings $securitySettings)
  {
    $this->securitySettings = $securitySettings;
  }
  
  public function getSecuritySettings()
  {
    return $this->securitySettings;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setServiceBindings($serviceBindings)
  {
    $this->serviceBindings = $serviceBindings;
  }
  
  public function getServiceBindings()
  {
    return $this->serviceBindings;
  }
  
  public function setServiceLbPolicy($serviceLbPolicy)
  {
    $this->serviceLbPolicy = $serviceLbPolicy;
  }
  
  public function getServiceLbPolicy()
  {
    return $this->serviceLbPolicy;
  }
  
  public function setSessionAffinity($sessionAffinity)
  {
    $this->sessionAffinity = $sessionAffinity;
  }
  
  public function getSessionAffinity()
  {
    return $this->sessionAffinity;
  }
  
  public function setStrongSessionAffinityCookie(BackendServiceHttpCookie $strongSessionAffinityCookie)
  {
    $this->strongSessionAffinityCookie = $strongSessionAffinityCookie;
  }
  
  public function getStrongSessionAffinityCookie()
  {
    return $this->strongSessionAffinityCookie;
  }
  
  public function setSubsetting(Subsetting $subsetting)
  {
    $this->subsetting = $subsetting;
  }
  
  public function getSubsetting()
  {
    return $this->subsetting;
  }
  
  public function setTimeoutSec($timeoutSec)
  {
    $this->timeoutSec = $timeoutSec;
  }
  
  public function getTimeoutSec()
  {
    return $this->timeoutSec;
  }
  
  public function setTlsSettings(BackendServiceTlsSettings $tlsSettings)
  {
    $this->tlsSettings = $tlsSettings;
  }
  
  public function getTlsSettings()
  {
    return $this->tlsSettings;
  }
  
  public function setUsedBy($usedBy)
  {
    $this->usedBy = $usedBy;
  }
  
  public function getUsedBy()
  {
    return $this->usedBy;
  }
}


class_alias(BackendService::class, 'Google_Service_Compute_BackendService');
