<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ParameterDefinition extends \Google\Model
{
  
  public const TYPE_PARAMETER_TYPE_UNSPECIFIED = 'PARAMETER_TYPE_UNSPECIFIED';
  
  public const TYPE_STRING = 'STRING';
  
  public const TYPE_NUMBER = 'NUMBER';
  
  public const TYPE_BOOLEAN = 'BOOLEAN';
  
  public const TYPE_NULL = 'NULL';
  
  public const TYPE_OBJECT = 'OBJECT';
  
  public const TYPE_LIST = 'LIST';
  
  public $description;
  
  public $name;
  
  public $type;
  protected $typeSchemaType = GoogleCloudDialogflowCxV3TypeSchema::class;
  protected $typeSchemaDataType = '';

  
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
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setTypeSchema(GoogleCloudDialogflowCxV3TypeSchema $typeSchema)
  {
    $this->typeSchema = $typeSchema;
  }
  
  public function getTypeSchema()
  {
    return $this->typeSchema;
  }
}


class_alias(GoogleCloudDialogflowCxV3ParameterDefinition::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ParameterDefinition');
