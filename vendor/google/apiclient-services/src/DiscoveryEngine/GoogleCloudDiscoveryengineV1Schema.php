<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1Schema extends \Google\Model
{
  
  public $jsonSchema;
  
  public $name;
  
  public $structSchema;

  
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


class_alias(GoogleCloudDiscoveryengineV1Schema::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1Schema');
