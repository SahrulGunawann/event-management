<?php


namespace Google\Service\CloudFunctions;

class ServiceConfig extends \Google\Collection
{
  
  public const INGRESS_SETTINGS_INGRESS_SETTINGS_UNSPECIFIED = 'INGRESS_SETTINGS_UNSPECIFIED';
  
  public const INGRESS_SETTINGS_ALLOW_ALL = 'ALLOW_ALL';
  
  public const INGRESS_SETTINGS_ALLOW_INTERNAL_ONLY = 'ALLOW_INTERNAL_ONLY';
  
  public const INGRESS_SETTINGS_ALLOW_INTERNAL_AND_GCLB = 'ALLOW_INTERNAL_AND_GCLB';
  
  public const SECURITY_LEVEL_SECURITY_LEVEL_UNSPECIFIED = 'SECURITY_LEVEL_UNSPECIFIED';
  
  public const SECURITY_LEVEL_SECURE_ALWAYS = 'SECURE_ALWAYS';
  
  public const SECURITY_LEVEL_SECURE_OPTIONAL = 'SECURE_OPTIONAL';
  
  public const VPC_CONNECTOR_EGRESS_SETTINGS_VPC_CONNECTOR_EGRESS_SETTINGS_UNSPECIFIED = 'VPC_CONNECTOR_EGRESS_SETTINGS_UNSPECIFIED';
  
  public const VPC_CONNECTOR_EGRESS_SETTINGS_PRIVATE_RANGES_ONLY = 'PRIVATE_RANGES_ONLY';
  
  public const VPC_CONNECTOR_EGRESS_SETTINGS_ALL_TRAFFIC = 'ALL_TRAFFIC';
  protected $collection_key = 'secretVolumes';
  
  public $allTrafficOnLatestRevision;
  
  public $availableCpu;
  
  public $availableMemory;
  
  public $binaryAuthorizationPolicy;
  
  public $environmentVariables;
  
  public $ingressSettings;
  
  public $maxInstanceCount;
  
  public $maxInstanceRequestConcurrency;
  
  public $minInstanceCount;
  
  public $revision;
  protected $secretEnvironmentVariablesType = SecretEnvVar::class;
  protected $secretEnvironmentVariablesDataType = 'array';
  protected $secretVolumesType = SecretVolume::class;
  protected $secretVolumesDataType = 'array';
  
  public $securityLevel;
  
  public $service;
  
  public $serviceAccountEmail;
  
  public $timeoutSeconds;
  
  public $uri;
  
  public $vpcConnector;
  
  public $vpcConnectorEgressSettings;

  
  public function setAllTrafficOnLatestRevision($allTrafficOnLatestRevision)
  {
    $this->allTrafficOnLatestRevision = $allTrafficOnLatestRevision;
  }
  
  public function getAllTrafficOnLatestRevision()
  {
    return $this->allTrafficOnLatestRevision;
  }
  
  public function setAvailableCpu($availableCpu)
  {
    $this->availableCpu = $availableCpu;
  }
  
  public function getAvailableCpu()
  {
    return $this->availableCpu;
  }
  
  public function setAvailableMemory($availableMemory)
  {
    $this->availableMemory = $availableMemory;
  }
  
  public function getAvailableMemory()
  {
    return $this->availableMemory;
  }
  
  public function setBinaryAuthorizationPolicy($binaryAuthorizationPolicy)
  {
    $this->binaryAuthorizationPolicy = $binaryAuthorizationPolicy;
  }
  
  public function getBinaryAuthorizationPolicy()
  {
    return $this->binaryAuthorizationPolicy;
  }
  
  public function setEnvironmentVariables($environmentVariables)
  {
    $this->environmentVariables = $environmentVariables;
  }
  
  public function getEnvironmentVariables()
  {
    return $this->environmentVariables;
  }
  
  public function setIngressSettings($ingressSettings)
  {
    $this->ingressSettings = $ingressSettings;
  }
  
  public function getIngressSettings()
  {
    return $this->ingressSettings;
  }
  
  public function setMaxInstanceCount($maxInstanceCount)
  {
    $this->maxInstanceCount = $maxInstanceCount;
  }
  
  public function getMaxInstanceCount()
  {
    return $this->maxInstanceCount;
  }
  
  public function setMaxInstanceRequestConcurrency($maxInstanceRequestConcurrency)
  {
    $this->maxInstanceRequestConcurrency = $maxInstanceRequestConcurrency;
  }
  
  public function getMaxInstanceRequestConcurrency()
  {
    return $this->maxInstanceRequestConcurrency;
  }
  
  public function setMinInstanceCount($minInstanceCount)
  {
    $this->minInstanceCount = $minInstanceCount;
  }
  
  public function getMinInstanceCount()
  {
    return $this->minInstanceCount;
  }
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
  
  public function setSecretEnvironmentVariables($secretEnvironmentVariables)
  {
    $this->secretEnvironmentVariables = $secretEnvironmentVariables;
  }
  
  public function getSecretEnvironmentVariables()
  {
    return $this->secretEnvironmentVariables;
  }
  
  public function setSecretVolumes($secretVolumes)
  {
    $this->secretVolumes = $secretVolumes;
  }
  
  public function getSecretVolumes()
  {
    return $this->secretVolumes;
  }
  
  public function setSecurityLevel($securityLevel)
  {
    $this->securityLevel = $securityLevel;
  }
  
  public function getSecurityLevel()
  {
    return $this->securityLevel;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
  }
  
  public function setTimeoutSeconds($timeoutSeconds)
  {
    $this->timeoutSeconds = $timeoutSeconds;
  }
  
  public function getTimeoutSeconds()
  {
    return $this->timeoutSeconds;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setVpcConnector($vpcConnector)
  {
    $this->vpcConnector = $vpcConnector;
  }
  
  public function getVpcConnector()
  {
    return $this->vpcConnector;
  }
  
  public function setVpcConnectorEgressSettings($vpcConnectorEgressSettings)
  {
    $this->vpcConnectorEgressSettings = $vpcConnectorEgressSettings;
  }
  
  public function getVpcConnectorEgressSettings()
  {
    return $this->vpcConnectorEgressSettings;
  }
}


class_alias(ServiceConfig::class, 'Google_Service_CloudFunctions_ServiceConfig');
