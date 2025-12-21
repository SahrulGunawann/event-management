<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoWorkflowParameterEntry extends \Google\Collection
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
  public const IN_OUT_TYPE_IN_OUT_TYPE_UNSPECIFIED = 'IN_OUT_TYPE_UNSPECIFIED';
  
  public const IN_OUT_TYPE_IN = 'IN';
  
  public const IN_OUT_TYPE_OUT = 'OUT';
  
  public const IN_OUT_TYPE_IN_OUT = 'IN_OUT';
  protected $collection_key = 'children';
  protected $attributesType = EnterpriseCrmEventbusProtoAttributes::class;
  protected $attributesDataType = '';
  protected $childrenType = EnterpriseCrmFrontendsEventbusProtoWorkflowParameterEntry::class;
  protected $childrenDataType = 'array';
  
  public $containsLargeData;
  
  public $dataType;
  protected $defaultValueType = EnterpriseCrmFrontendsEventbusProtoParameterValueType::class;
  protected $defaultValueDataType = '';
  
  public $description;
  
  public $inOutType;
  
  public $isTransient;
  
  public $jsonSchema;
  
  public $key;
  
  public $name;
  protected $producedByType = EnterpriseCrmEventbusProtoNodeIdentifier::class;
  protected $producedByDataType = '';
  
  public $producer;
  
  public $protoDefName;
  
  public $protoDefPath;
  
  public $required;

  
  public function setAttributes(EnterpriseCrmEventbusProtoAttributes $attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setChildren($children)
  {
    $this->children = $children;
  }
  
  public function getChildren()
  {
    return $this->children;
  }
  
  public function setContainsLargeData($containsLargeData)
  {
    $this->containsLargeData = $containsLargeData;
  }
  
  public function getContainsLargeData()
  {
    return $this->containsLargeData;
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
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setInOutType($inOutType)
  {
    $this->inOutType = $inOutType;
  }
  
  public function getInOutType()
  {
    return $this->inOutType;
  }
  
  public function setIsTransient($isTransient)
  {
    $this->isTransient = $isTransient;
  }
  
  public function getIsTransient()
  {
    return $this->isTransient;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProducedBy(EnterpriseCrmEventbusProtoNodeIdentifier $producedBy)
  {
    $this->producedBy = $producedBy;
  }
  
  public function getProducedBy()
  {
    return $this->producedBy;
  }
  
  public function setProducer($producer)
  {
    $this->producer = $producer;
  }
  
  public function getProducer()
  {
    return $this->producer;
  }
  
  public function setProtoDefName($protoDefName)
  {
    $this->protoDefName = $protoDefName;
  }
  
  public function getProtoDefName()
  {
    return $this->protoDefName;
  }
  
  public function setProtoDefPath($protoDefPath)
  {
    $this->protoDefPath = $protoDefPath;
  }
  
  public function getProtoDefPath()
  {
    return $this->protoDefPath;
  }
  
  public function setRequired($required)
  {
    $this->required = $required;
  }
  
  public function getRequired()
  {
    return $this->required;
  }
}


class_alias(EnterpriseCrmFrontendsEventbusProtoWorkflowParameterEntry::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoWorkflowParameterEntry');
