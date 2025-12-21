<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoParamSpecEntry extends \Google\Model
{
  public const DATA_TYPE_DATA_TYPE_UNSPECIFIED = 'DATA_TYPE_UNSPECIFIED';
  public const DATA_TYPE_STRING_VALUE = 'STRING_VALUE';
  public const DATA_TYPE_INT_VALUE = 'INT_VALUE';
  public const DATA_TYPE_DOUBLE_VALUE = 'DOUBLE_VALUE';
  public const DATA_TYPE_BOOLEAN_VALUE = 'BOOLEAN_VALUE';
  public const DATA_TYPE_PROTO_VALUE = 'PROTO_VALUE';
  public const DATA_TYPE_SERIALIZED_OBJECT_VALUE = 'SERIALIZED_OBJECT_VALUE';
  public const DATA_TYPE_STRING_ARRAY = 'STRING_ARRAY';
  public const DATA_TYPE_INT_ARRAY = 'INT_ARRAY';
  public const DATA_TYPE_DOUBLE_ARRAY = 'DOUBLE_ARRAY';
  public const DATA_TYPE_PROTO_ARRAY = 'PROTO_ARRAY';
  public const DATA_TYPE_PROTO_ENUM = 'PROTO_ENUM';
  public const DATA_TYPE_BOOLEAN_ARRAY = 'BOOLEAN_ARRAY';
  public const DATA_TYPE_PROTO_ENUM_ARRAY = 'PROTO_ENUM_ARRAY';
  
  public const DATA_TYPE_BYTES = 'BYTES';
  public const DATA_TYPE_BYTES_ARRAY = 'BYTES_ARRAY';
  public const DATA_TYPE_NON_SERIALIZABLE_OBJECT = 'NON_SERIALIZABLE_OBJECT';
  public const DATA_TYPE_JSON_VALUE = 'JSON_VALUE';
  
  public $className;
  
  public $collectionElementClassName;
  protected $configType = EnterpriseCrmEventbusProtoParamSpecEntryConfig::class;
  protected $configDataType = '';
  
  public $dataType;
  protected $defaultValueType = EnterpriseCrmFrontendsEventbusProtoParameterValueType::class;
  protected $defaultValueDataType = '';
  
  public $isDeprecated;
  
  public $isOutput;
  
  public $jsonSchema;
  
  public $key;
  protected $protoDefType = EnterpriseCrmEventbusProtoParamSpecEntryProtoDefinition::class;
  protected $protoDefDataType = '';
  
  public $required;
  protected $validationRuleType = EnterpriseCrmEventbusProtoParamSpecEntryValidationRule::class;
  protected $validationRuleDataType = '';

  
  public function setClassName($className)
  {
    $this->className = $className;
  }
  
  public function getClassName()
  {
    return $this->className;
  }
  
  public function setCollectionElementClassName($collectionElementClassName)
  {
    $this->collectionElementClassName = $collectionElementClassName;
  }
  
  public function getCollectionElementClassName()
  {
    return $this->collectionElementClassName;
  }
  
  public function setConfig(EnterpriseCrmEventbusProtoParamSpecEntryConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setDefaultValue(EnterpriseCrmFrontendsEventbusProtoParameterValueType $defaultValue)
  {
    $this->defaultValue = $defaultValue;
  }
  
  public function getDefaultValue()
  {
    return $this->defaultValue;
  }
  
  public function setIsDeprecated($isDeprecated)
  {
    $this->isDeprecated = $isDeprecated;
  }
  
  public function getIsDeprecated()
  {
    return $this->isDeprecated;
  }
  
  public function setIsOutput($isOutput)
  {
    $this->isOutput = $isOutput;
  }
  
  public function getIsOutput()
  {
    return $this->isOutput;
  }
  
  public function setJsonSchema($jsonSchema)
  {
    $this->jsonSchema = $jsonSchema;
  }
  
  public function getJsonSchema()
  {
    return $this->jsonSchema;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setProtoDef(EnterpriseCrmEventbusProtoParamSpecEntryProtoDefinition $protoDef)
  {
    $this->protoDef = $protoDef;
  }
  
  public function getProtoDef()
  {
    return $this->protoDef;
  }
  
  public function setRequired($required)
  {
    $this->required = $required;
  }
  
  public function getRequired()
  {
    return $this->required;
  }
  
  public function setValidationRule(EnterpriseCrmEventbusProtoParamSpecEntryValidationRule $validationRule)
  {
    $this->validationRule = $validationRule;
  }
  
  public function getValidationRule()
  {
    return $this->validationRule;
  }
}


class_alias(EnterpriseCrmFrontendsEventbusProtoParamSpecEntry::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoParamSpecEntry');
