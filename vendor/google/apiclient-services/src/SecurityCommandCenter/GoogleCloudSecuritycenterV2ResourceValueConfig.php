<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2ResourceValueConfig extends \Google\Collection
{
  
  public const CLOUD_PROVIDER_CLOUD_PROVIDER_UNSPECIFIED = 'CLOUD_PROVIDER_UNSPECIFIED';
  
  public const CLOUD_PROVIDER_GOOGLE_CLOUD_PLATFORM = 'GOOGLE_CLOUD_PLATFORM';
  
  public const CLOUD_PROVIDER_AMAZON_WEB_SERVICES = 'AMAZON_WEB_SERVICES';
  
  public const CLOUD_PROVIDER_MICROSOFT_AZURE = 'MICROSOFT_AZURE';
  
  public const RESOURCE_VALUE_RESOURCE_VALUE_UNSPECIFIED = 'RESOURCE_VALUE_UNSPECIFIED';
  
  public const RESOURCE_VALUE_HIGH = 'HIGH';
  
  public const RESOURCE_VALUE_MEDIUM = 'MEDIUM';
  
  public const RESOURCE_VALUE_LOW = 'LOW';
  
  public const RESOURCE_VALUE_NONE = 'NONE';
  protected $collection_key = 'tagValues';
  
  public $cloudProvider;
  
  public $createTime;
  
  public $description;
  
  public $name;
  
  public $resourceLabelsSelector;
  
  public $resourceType;
  
  public $resourceValue;
  
  public $scope;
  protected $sensitiveDataProtectionMappingType = GoogleCloudSecuritycenterV2SensitiveDataProtectionMapping::class;
  protected $sensitiveDataProtectionMappingDataType = '';
  
  public $tagValues;
  
  public $updateTime;

  
  public function setCloudProvider($cloudProvider)
  {
    $this->cloudProvider = $cloudProvider;
  }
  
  public function getCloudProvider()
  {
    return $this->cloudProvider;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceLabelsSelector($resourceLabelsSelector)
  {
    $this->resourceLabelsSelector = $resourceLabelsSelector;
  }
  
  public function getResourceLabelsSelector()
  {
    return $this->resourceLabelsSelector;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setResourceValue($resourceValue)
  {
    $this->resourceValue = $resourceValue;
  }
  
  public function getResourceValue()
  {
    return $this->resourceValue;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setSensitiveDataProtectionMapping(GoogleCloudSecuritycenterV2SensitiveDataProtectionMapping $sensitiveDataProtectionMapping)
  {
    $this->sensitiveDataProtectionMapping = $sensitiveDataProtectionMapping;
  }
  
  public function getSensitiveDataProtectionMapping()
  {
    return $this->sensitiveDataProtectionMapping;
  }
  
  public function setTagValues($tagValues)
  {
    $this->tagValues = $tagValues;
  }
  
  public function getTagValues()
  {
    return $this->tagValues;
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


class_alias(GoogleCloudSecuritycenterV2ResourceValueConfig::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2ResourceValueConfig');
