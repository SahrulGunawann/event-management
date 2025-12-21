<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1Assistant extends \Google\Model
{
  
  public const WEB_GROUNDING_TYPE_WEB_GROUNDING_TYPE_UNSPECIFIED = 'WEB_GROUNDING_TYPE_UNSPECIFIED';
  
  public const WEB_GROUNDING_TYPE_WEB_GROUNDING_TYPE_DISABLED = 'WEB_GROUNDING_TYPE_DISABLED';
  
  public const WEB_GROUNDING_TYPE_WEB_GROUNDING_TYPE_GOOGLE_SEARCH = 'WEB_GROUNDING_TYPE_GOOGLE_SEARCH';
  
  public const WEB_GROUNDING_TYPE_WEB_GROUNDING_TYPE_ENTERPRISE_WEB_SEARCH = 'WEB_GROUNDING_TYPE_ENTERPRISE_WEB_SEARCH';
  protected $customerPolicyType = GoogleCloudDiscoveryengineV1AssistantCustomerPolicy::class;
  protected $customerPolicyDataType = '';
  
  public $description;
  
  public $displayName;
  protected $enabledToolsType = GoogleCloudDiscoveryengineV1AssistantToolList::class;
  protected $enabledToolsDataType = 'map';
  protected $generationConfigType = GoogleCloudDiscoveryengineV1AssistantGenerationConfig::class;
  protected $generationConfigDataType = '';
  
  public $name;
  
  public $webGroundingType;

  
  public function setCustomerPolicy(GoogleCloudDiscoveryengineV1AssistantCustomerPolicy $customerPolicy)
  {
    $this->customerPolicy = $customerPolicy;
  }
  
  public function getCustomerPolicy()
  {
    return $this->customerPolicy;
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
  
  public function setEnabledTools($enabledTools)
  {
    $this->enabledTools = $enabledTools;
  }
  
  public function getEnabledTools()
  {
    return $this->enabledTools;
  }
  
  public function setGenerationConfig(GoogleCloudDiscoveryengineV1AssistantGenerationConfig $generationConfig)
  {
    $this->generationConfig = $generationConfig;
  }
  
  public function getGenerationConfig()
  {
    return $this->generationConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setWebGroundingType($webGroundingType)
  {
    $this->webGroundingType = $webGroundingType;
  }
  
  public function getWebGroundingType()
  {
    return $this->webGroundingType;
  }
}


class_alias(GoogleCloudDiscoveryengineV1Assistant::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1Assistant');
