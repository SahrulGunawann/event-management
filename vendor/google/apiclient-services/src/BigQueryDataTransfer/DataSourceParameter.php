<?php


namespace Google\Service\BigQueryDataTransfer;

class DataSourceParameter extends \Google\Collection
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_STRING = 'STRING';
  
  public const TYPE_INTEGER = 'INTEGER';
  
  public const TYPE_DOUBLE = 'DOUBLE';
  
  public const TYPE_BOOLEAN = 'BOOLEAN';
  
  public const TYPE_RECORD = 'RECORD';
  
  public const TYPE_PLUS_PAGE = 'PLUS_PAGE';
  
  public const TYPE_LIST = 'LIST';
  protected $collection_key = 'fields';
  
  public $allowedValues;
  
  public $deprecated;
  
  public $description;
  
  public $displayName;
  protected $fieldsType = DataSourceParameter::class;
  protected $fieldsDataType = 'array';
  
  public $immutable;
  
  public $maxListSize;
  
  public $maxValue;
  
  public $minValue;
  
  public $paramId;
  
  public $recurse;
  
  public $repeated;
  
  public $required;
  
  public $type;
  
  public $validationDescription;
  
  public $validationHelpUrl;
  
  public $validationRegex;

  
  public function setAllowedValues($allowedValues)
  {
    $this->allowedValues = $allowedValues;
  }
  
  public function getAllowedValues()
  {
    return $this->allowedValues;
  }
  
  public function setDeprecated($deprecated)
  {
    $this->deprecated = $deprecated;
  }
  
  public function getDeprecated()
  {
    return $this->deprecated;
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
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setImmutable($immutable)
  {
    $this->immutable = $immutable;
  }
  
  public function getImmutable()
  {
    return $this->immutable;
  }
  
  public function setMaxListSize($maxListSize)
  {
    $this->maxListSize = $maxListSize;
  }
  
  public function getMaxListSize()
  {
    return $this->maxListSize;
  }
  public function setMaxValue($maxValue)
  {
    $this->maxValue = $maxValue;
  }
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  public function setMinValue($minValue)
  {
    $this->minValue = $minValue;
  }
  public function getMinValue()
  {
    return $this->minValue;
  }
  
  public function setParamId($paramId)
  {
    $this->paramId = $paramId;
  }
  
  public function getParamId()
  {
    return $this->paramId;
  }
  
  public function setRecurse($recurse)
  {
    $this->recurse = $recurse;
  }
  
  public function getRecurse()
  {
    return $this->recurse;
  }
  
  public function setRepeated($repeated)
  {
    $this->repeated = $repeated;
  }
  
  public function getRepeated()
  {
    return $this->repeated;
  }
  
  public function setRequired($required)
  {
    $this->required = $required;
  }
  
  public function getRequired()
  {
    return $this->required;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValidationDescription($validationDescription)
  {
    $this->validationDescription = $validationDescription;
  }
  
  public function getValidationDescription()
  {
    return $this->validationDescription;
  }
  
  public function setValidationHelpUrl($validationHelpUrl)
  {
    $this->validationHelpUrl = $validationHelpUrl;
  }
  
  public function getValidationHelpUrl()
  {
    return $this->validationHelpUrl;
  }
  
  public function setValidationRegex($validationRegex)
  {
    $this->validationRegex = $validationRegex;
  }
  
  public function getValidationRegex()
  {
    return $this->validationRegex;
  }
}


class_alias(DataSourceParameter::class, 'Google_Service_BigQueryDataTransfer_DataSourceParameter');
