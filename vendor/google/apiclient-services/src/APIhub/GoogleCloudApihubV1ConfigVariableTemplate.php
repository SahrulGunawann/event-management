<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ConfigVariableTemplate extends \Google\Collection
{
  
  public const VALUE_TYPE_VALUE_TYPE_UNSPECIFIED = 'VALUE_TYPE_UNSPECIFIED';
  
  public const VALUE_TYPE_STRING = 'STRING';
  
  public const VALUE_TYPE_INT = 'INT';
  
  public const VALUE_TYPE_BOOL = 'BOOL';
  
  public const VALUE_TYPE_SECRET = 'SECRET';
  
  public const VALUE_TYPE_ENUM = 'ENUM';
  
  public const VALUE_TYPE_MULTI_SELECT = 'MULTI_SELECT';
  
  public const VALUE_TYPE_MULTI_STRING = 'MULTI_STRING';
  
  public const VALUE_TYPE_MULTI_INT = 'MULTI_INT';
  protected $collection_key = 'multiSelectOptions';
  
  public $description;
  protected $enumOptionsType = GoogleCloudApihubV1ConfigValueOption::class;
  protected $enumOptionsDataType = 'array';
  
  public $id;
  protected $multiSelectOptionsType = GoogleCloudApihubV1ConfigValueOption::class;
  protected $multiSelectOptionsDataType = 'array';
  
  public $required;
  
  public $validationRegex;
  
  public $valueType;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnumOptions($enumOptions)
  {
    $this->enumOptions = $enumOptions;
  }
  
  public function getEnumOptions()
  {
    return $this->enumOptions;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMultiSelectOptions($multiSelectOptions)
  {
    $this->multiSelectOptions = $multiSelectOptions;
  }
  
  public function getMultiSelectOptions()
  {
    return $this->multiSelectOptions;
  }
  
  public function setRequired($required)
  {
    $this->required = $required;
  }
  
  public function getRequired()
  {
    return $this->required;
  }
  
  public function setValidationRegex($validationRegex)
  {
    $this->validationRegex = $validationRegex;
  }
  
  public function getValidationRegex()
  {
    return $this->validationRegex;
  }
  
  public function setValueType($valueType)
  {
    $this->valueType = $valueType;
  }
  
  public function getValueType()
  {
    return $this->valueType;
  }
}


class_alias(GoogleCloudApihubV1ConfigVariableTemplate::class, 'Google_Service_APIhub_GoogleCloudApihubV1ConfigVariableTemplate');
