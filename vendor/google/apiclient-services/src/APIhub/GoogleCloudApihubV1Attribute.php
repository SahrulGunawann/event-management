<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Attribute extends \Google\Collection
{
  
  public const DATA_TYPE_DATA_TYPE_UNSPECIFIED = 'DATA_TYPE_UNSPECIFIED';
  
  public const DATA_TYPE_ENUM = 'ENUM';
  
  public const DATA_TYPE_JSON = 'JSON';
  
  public const DATA_TYPE_STRING = 'STRING';
  
  public const DATA_TYPE_URI = 'URI';
  
  public const DEFINITION_TYPE_DEFINITION_TYPE_UNSPECIFIED = 'DEFINITION_TYPE_UNSPECIFIED';
  
  public const DEFINITION_TYPE_SYSTEM_DEFINED = 'SYSTEM_DEFINED';
  
  public const DEFINITION_TYPE_USER_DEFINED = 'USER_DEFINED';
  
  public const SCOPE_SCOPE_UNSPECIFIED = 'SCOPE_UNSPECIFIED';
  
  public const SCOPE_API = 'API';
  
  public const SCOPE_VERSION = 'VERSION';
  
  public const SCOPE_SPEC = 'SPEC';
  
  public const SCOPE_API_OPERATION = 'API_OPERATION';
  
  public const SCOPE_DEPLOYMENT = 'DEPLOYMENT';
  
  public const SCOPE_DEPENDENCY = 'DEPENDENCY';
  
  public const SCOPE_DEFINITION = 'DEFINITION';
  
  public const SCOPE_EXTERNAL_API = 'EXTERNAL_API';
  
  public const SCOPE_PLUGIN = 'PLUGIN';
  protected $collection_key = 'allowedValues';
  protected $allowedValuesType = GoogleCloudApihubV1AllowedValue::class;
  protected $allowedValuesDataType = 'array';
  
  public $cardinality;
  
  public $createTime;
  
  public $dataType;
  
  public $definitionType;
  
  public $description;
  
  public $displayName;
  
  public $mandatory;
  
  public $name;
  
  public $scope;
  
  public $updateTime;

  
  public function setAllowedValues($allowedValues)
  {
    $this->allowedValues = $allowedValues;
  }
  
  public function getAllowedValues()
  {
    return $this->allowedValues;
  }
  
  public function setCardinality($cardinality)
  {
    $this->cardinality = $cardinality;
  }
  
  public function getCardinality()
  {
    return $this->cardinality;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setDefinitionType($definitionType)
  {
    $this->definitionType = $definitionType;
  }
  
  public function getDefinitionType()
  {
    return $this->definitionType;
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
  
  public function setMandatory($mandatory)
  {
    $this->mandatory = $mandatory;
  }
  
  public function getMandatory()
  {
    return $this->mandatory;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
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


class_alias(GoogleCloudApihubV1Attribute::class, 'Google_Service_APIhub_GoogleCloudApihubV1Attribute');
