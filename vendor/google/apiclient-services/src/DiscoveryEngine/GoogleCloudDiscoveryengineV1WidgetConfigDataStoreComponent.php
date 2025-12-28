<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1WidgetConfigDataStoreComponent extends \Google\Model
{
  
  public const DATA_STORE_CONFIG_TYPE_DATA_STORE_CONFIG_TYPE_UNSPECIFIED = 'DATA_STORE_CONFIG_TYPE_UNSPECIFIED';
  
  public const DATA_STORE_CONFIG_TYPE_ALLOW_DB_CONFIG = 'ALLOW_DB_CONFIG';
  
  public const DATA_STORE_CONFIG_TYPE_THIRD_PARTY_OAUTH_CONFIG = 'THIRD_PARTY_OAUTH_CONFIG';
  
  public const DATA_STORE_CONFIG_TYPE_NOTEBOOKLM_CONFIG = 'NOTEBOOKLM_CONFIG';
  
  public $dataStoreConfigType;
  
  public $displayName;
  
  public $entityName;
  
  public $id;
  
  public $name;

  
  public function setDataStoreConfigType($dataStoreConfigType)
  {
    $this->dataStoreConfigType = $dataStoreConfigType;
  }
  
  public function getDataStoreConfigType()
  {
    return $this->dataStoreConfigType;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEntityName($entityName)
  {
    $this->entityName = $entityName;
  }
  
  public function getEntityName()
  {
    return $this->entityName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDiscoveryengineV1WidgetConfigDataStoreComponent::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1WidgetConfigDataStoreComponent');
