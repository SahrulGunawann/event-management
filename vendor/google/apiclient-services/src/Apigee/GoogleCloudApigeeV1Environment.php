<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Environment extends \Google\Model
{
  
  public const API_PROXY_TYPE_API_PROXY_TYPE_UNSPECIFIED = 'API_PROXY_TYPE_UNSPECIFIED';
  
  public const API_PROXY_TYPE_PROGRAMMABLE = 'PROGRAMMABLE';
  
  public const API_PROXY_TYPE_CONFIGURABLE = 'CONFIGURABLE';
  
  public const DEPLOYMENT_TYPE_DEPLOYMENT_TYPE_UNSPECIFIED = 'DEPLOYMENT_TYPE_UNSPECIFIED';
  
  public const DEPLOYMENT_TYPE_PROXY = 'PROXY';
  
  public const DEPLOYMENT_TYPE_ARCHIVE = 'ARCHIVE';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const TYPE_ENVIRONMENT_TYPE_UNSPECIFIED = 'ENVIRONMENT_TYPE_UNSPECIFIED';
  
  public const TYPE_BASE = 'BASE';
  
  public const TYPE_INTERMEDIATE = 'INTERMEDIATE';
  
  public const TYPE_COMPREHENSIVE = 'COMPREHENSIVE';
  
  public $apiProxyType;
  protected $clientIpResolutionConfigType = GoogleCloudApigeeV1EnvironmentClientIPResolutionConfig::class;
  protected $clientIpResolutionConfigDataType = '';
  
  public $createdAt;
  
  public $deploymentType;
  
  public $description;
  
  public $displayName;
  
  public $forwardProxyUri;
  
  public $hasAttachedFlowHooks;
  
  public $lastModifiedAt;
  
  public $name;
  protected $nodeConfigType = GoogleCloudApigeeV1NodeConfig::class;
  protected $nodeConfigDataType = '';
  protected $propertiesType = GoogleCloudApigeeV1Properties::class;
  protected $propertiesDataType = '';
  
  public $state;
  
  public $type;

  
  public function setApiProxyType($apiProxyType)
  {
    $this->apiProxyType = $apiProxyType;
  }
  
  public function getApiProxyType()
  {
    return $this->apiProxyType;
  }
  
  public function setClientIpResolutionConfig(GoogleCloudApigeeV1EnvironmentClientIPResolutionConfig $clientIpResolutionConfig)
  {
    $this->clientIpResolutionConfig = $clientIpResolutionConfig;
  }
  
  public function getClientIpResolutionConfig()
  {
    return $this->clientIpResolutionConfig;
  }
  
  public function setCreatedAt($createdAt)
  {
    $this->createdAt = $createdAt;
  }
  
  public function getCreatedAt()
  {
    return $this->createdAt;
  }
  
  public function setDeploymentType($deploymentType)
  {
    $this->deploymentType = $deploymentType;
  }
  
  public function getDeploymentType()
  {
    return $this->deploymentType;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setForwardProxyUri($forwardProxyUri)
  {
    $this->forwardProxyUri = $forwardProxyUri;
  }
  
  public function getForwardProxyUri()
  {
    return $this->forwardProxyUri;
  }
  
  public function setHasAttachedFlowHooks($hasAttachedFlowHooks)
  {
    $this->hasAttachedFlowHooks = $hasAttachedFlowHooks;
  }
  
  public function getHasAttachedFlowHooks()
  {
    return $this->hasAttachedFlowHooks;
  }
  
  public function setLastModifiedAt($lastModifiedAt)
  {
    $this->lastModifiedAt = $lastModifiedAt;
  }
  
  public function getLastModifiedAt()
  {
    return $this->lastModifiedAt;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeConfig(GoogleCloudApigeeV1NodeConfig $nodeConfig)
  {
    $this->nodeConfig = $nodeConfig;
  }
  
  public function getNodeConfig()
  {
    return $this->nodeConfig;
  }
  
  public function setProperties(GoogleCloudApigeeV1Properties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudApigeeV1Environment::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Environment');
