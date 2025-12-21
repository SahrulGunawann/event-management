<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaDataConnectorSourceEntity extends \Google\Model
{
  
  public $dataStore;
  
  public $entityName;
  protected $healthcareFhirConfigType = GoogleCloudDiscoveryengineV1alphaHealthcareFhirConfig::class;
  protected $healthcareFhirConfigDataType = '';
  
  public $jsonParams;
  
  public $keyPropertyMappings;
  
  public $params;
  protected $startingSchemaType = GoogleCloudDiscoveryengineV1alphaSchema::class;
  protected $startingSchemaDataType = '';

  
  public function setDataStore($dataStore)
  {
    $this->dataStore = $dataStore;
  }
  
  public function getDataStore()
  {
    return $this->dataStore;
  }
  
  public function setEntityName($entityName)
  {
    $this->entityName = $entityName;
  }
  
  public function getEntityName()
  {
    return $this->entityName;
  }
  
  public function setHealthcareFhirConfig(GoogleCloudDiscoveryengineV1alphaHealthcareFhirConfig $healthcareFhirConfig)
  {
    $this->healthcareFhirConfig = $healthcareFhirConfig;
  }
  
  public function getHealthcareFhirConfig()
  {
    return $this->healthcareFhirConfig;
  }
  
  public function setJsonParams($jsonParams)
  {
    $this->jsonParams = $jsonParams;
  }
  
  public function getJsonParams()
  {
    return $this->jsonParams;
  }
  
  public function setKeyPropertyMappings($keyPropertyMappings)
  {
    $this->keyPropertyMappings = $keyPropertyMappings;
  }
  
  public function getKeyPropertyMappings()
  {
    return $this->keyPropertyMappings;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setStartingSchema(GoogleCloudDiscoveryengineV1alphaSchema $startingSchema)
  {
    $this->startingSchema = $startingSchema;
  }
  
  public function getStartingSchema()
  {
    return $this->startingSchema;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaDataConnectorSourceEntity::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaDataConnectorSourceEntity');
