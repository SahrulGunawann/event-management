<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Plugin extends \Google\Collection
{
  
  public const GATEWAY_TYPE_GATEWAY_TYPE_UNSPECIFIED = 'GATEWAY_TYPE_UNSPECIFIED';
  
  public const GATEWAY_TYPE_APIGEE_X_AND_HYBRID = 'APIGEE_X_AND_HYBRID';
  
  public const GATEWAY_TYPE_APIGEE_EDGE_PUBLIC_CLOUD = 'APIGEE_EDGE_PUBLIC_CLOUD';
  
  public const GATEWAY_TYPE_APIGEE_EDGE_PRIVATE_CLOUD = 'APIGEE_EDGE_PRIVATE_CLOUD';
  
  public const GATEWAY_TYPE_CLOUD_API_GATEWAY = 'CLOUD_API_GATEWAY';
  
  public const GATEWAY_TYPE_CLOUD_ENDPOINTS = 'CLOUD_ENDPOINTS';
  
  public const GATEWAY_TYPE_API_DISCOVERY = 'API_DISCOVERY';
  
  public const GATEWAY_TYPE_OTHERS = 'OTHERS';
  
  public const OWNERSHIP_TYPE_OWNERSHIP_TYPE_UNSPECIFIED = 'OWNERSHIP_TYPE_UNSPECIFIED';
  
  public const OWNERSHIP_TYPE_SYSTEM_OWNED = 'SYSTEM_OWNED';
  
  public const OWNERSHIP_TYPE_USER_OWNED = 'USER_OWNED';
  
  public const PLUGIN_CATEGORY_PLUGIN_CATEGORY_UNSPECIFIED = 'PLUGIN_CATEGORY_UNSPECIFIED';
  
  public const PLUGIN_CATEGORY_API_GATEWAY = 'API_GATEWAY';
  
  public const PLUGIN_CATEGORY_API_PRODUCER = 'API_PRODUCER';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_DISABLED = 'DISABLED';
  protected $collection_key = 'actionsConfig';
  protected $actionsConfigType = GoogleCloudApihubV1PluginActionConfig::class;
  protected $actionsConfigDataType = 'array';
  protected $configTemplateType = GoogleCloudApihubV1ConfigTemplate::class;
  protected $configTemplateDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  protected $documentationType = GoogleCloudApihubV1Documentation::class;
  protected $documentationDataType = '';
  
  public $gatewayType;
  protected $hostingServiceType = GoogleCloudApihubV1HostingService::class;
  protected $hostingServiceDataType = '';
  
  public $name;
  
  public $ownershipType;
  
  public $pluginCategory;
  
  public $state;
  protected $typeType = GoogleCloudApihubV1AttributeValues::class;
  protected $typeDataType = '';
  
  public $updateTime;

  
  public function setActionsConfig($actionsConfig)
  {
    $this->actionsConfig = $actionsConfig;
  }
  
  public function getActionsConfig()
  {
    return $this->actionsConfig;
  }
  
  public function setConfigTemplate(GoogleCloudApihubV1ConfigTemplate $configTemplate)
  {
    $this->configTemplate = $configTemplate;
  }
  
  public function getConfigTemplate()
  {
    return $this->configTemplate;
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
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDocumentation(GoogleCloudApihubV1Documentation $documentation)
  {
    $this->documentation = $documentation;
  }
  
  public function getDocumentation()
  {
    return $this->documentation;
  }
  
  public function setGatewayType($gatewayType)
  {
    $this->gatewayType = $gatewayType;
  }
  
  public function getGatewayType()
  {
    return $this->gatewayType;
  }
  
  public function setHostingService(GoogleCloudApihubV1HostingService $hostingService)
  {
    $this->hostingService = $hostingService;
  }
  
  public function getHostingService()
  {
    return $this->hostingService;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOwnershipType($ownershipType)
  {
    $this->ownershipType = $ownershipType;
  }
  
  public function getOwnershipType()
  {
    return $this->ownershipType;
  }
  
  public function setPluginCategory($pluginCategory)
  {
    $this->pluginCategory = $pluginCategory;
  }
  
  public function getPluginCategory()
  {
    return $this->pluginCategory;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType(GoogleCloudApihubV1AttributeValues $type)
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


class_alias(GoogleCloudApihubV1Plugin::class, 'Google_Service_APIhub_GoogleCloudApihubV1Plugin');
