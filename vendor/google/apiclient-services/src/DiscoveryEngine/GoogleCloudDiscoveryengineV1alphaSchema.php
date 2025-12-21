<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSchema extends \Google\Collection
{
  protected $collection_key = 'fieldConfigs';
  protected $fieldConfigsType = GoogleCloudDiscoveryengineV1alphaFieldConfig::class;
  protected $fieldConfigsDataType = 'array';
  
  public $jsonSchema;
  
  public $name;
  
  public $structSchema;

  
  public function setFieldConfigs($fieldConfigs)
  {
    $this->fieldConfigs = $fieldConfigs;
  }
  
  public function getFieldConfigs()
  {
    return $this->fieldConfigs;
  }
  
  public function setJsonSchema($jsonSchema)
  {
    $this->jsonSchema = $jsonSchema;
  }
  
  public function getJsonSchema()
  {
    return $this->jsonSchema;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStructSchema($structSchema)
  {
    $this->structSchema = $structSchema;
  }
  
  public function getStructSchema()
  {
    return $this->structSchema;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSchema::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSchema');
