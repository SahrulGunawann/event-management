<?php


namespace Google\Service\Connectors;

class Action extends \Google\Collection
{
  protected $collection_key = 'resultMetadata';
  
  public $description;
  
  public $displayName;
  protected $inputJsonSchemaType = JsonSchema::class;
  protected $inputJsonSchemaDataType = '';
  protected $inputParametersType = InputParameter::class;
  protected $inputParametersDataType = 'array';
  
  public $metadata;
  
  public $name;
  protected $resultJsonSchemaType = JsonSchema::class;
  protected $resultJsonSchemaDataType = '';
  protected $resultMetadataType = ResultMetadata::class;
  protected $resultMetadataDataType = 'array';

  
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
  
  public function setInputJsonSchema(JsonSchema $inputJsonSchema)
  {
    $this->inputJsonSchema = $inputJsonSchema;
  }
  
  public function getInputJsonSchema()
  {
    return $this->inputJsonSchema;
  }
  
  public function setInputParameters($inputParameters)
  {
    $this->inputParameters = $inputParameters;
  }
  
  public function getInputParameters()
  {
    return $this->inputParameters;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResultJsonSchema(JsonSchema $resultJsonSchema)
  {
    $this->resultJsonSchema = $resultJsonSchema;
  }
  
  public function getResultJsonSchema()
  {
    return $this->resultJsonSchema;
  }
  
  public function setResultMetadata($resultMetadata)
  {
    $this->resultMetadata = $resultMetadata;
  }
  
  public function getResultMetadata()
  {
    return $this->resultMetadata;
  }
}


class_alias(Action::class, 'Google_Service_Connectors_Action');
