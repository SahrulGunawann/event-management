<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoField extends \Google\Model
{
  
  public const CARDINALITY_UNSPECIFIED = 'UNSPECIFIED';
  
  public const CARDINALITY_OPTIONAL = 'OPTIONAL';
  public const FIELD_TYPE_DATA_TYPE_UNSPECIFIED = 'DATA_TYPE_UNSPECIFIED';
  public const FIELD_TYPE_STRING_VALUE = 'STRING_VALUE';
  public const FIELD_TYPE_INT_VALUE = 'INT_VALUE';
  public const FIELD_TYPE_DOUBLE_VALUE = 'DOUBLE_VALUE';
  public const FIELD_TYPE_BOOLEAN_VALUE = 'BOOLEAN_VALUE';
  public const FIELD_TYPE_PROTO_VALUE = 'PROTO_VALUE';
  public const FIELD_TYPE_SERIALIZED_OBJECT_VALUE = 'SERIALIZED_OBJECT_VALUE';
  public const FIELD_TYPE_STRING_ARRAY = 'STRING_ARRAY';
  public const FIELD_TYPE_INT_ARRAY = 'INT_ARRAY';
  public const FIELD_TYPE_DOUBLE_ARRAY = 'DOUBLE_ARRAY';
  public const FIELD_TYPE_PROTO_ARRAY = 'PROTO_ARRAY';
  public const FIELD_TYPE_PROTO_ENUM = 'PROTO_ENUM';
  public const FIELD_TYPE_BOOLEAN_ARRAY = 'BOOLEAN_ARRAY';
  public const FIELD_TYPE_PROTO_ENUM_ARRAY = 'PROTO_ENUM_ARRAY';
  
  public const FIELD_TYPE_BYTES = 'BYTES';
  public const FIELD_TYPE_BYTES_ARRAY = 'BYTES_ARRAY';
  public const FIELD_TYPE_NON_SERIALIZABLE_OBJECT = 'NON_SERIALIZABLE_OBJECT';
  public const FIELD_TYPE_JSON_VALUE = 'JSON_VALUE';
  
  public $cardinality;
  protected $defaultValueType = EnterpriseCrmEventbusProtoParameterValueType::class;
  protected $defaultValueDataType = '';
  
  public $fieldType;
  
  public $protoDefPath;
  
  public $referenceKey;
  protected $transformExpressionType = EnterpriseCrmEventbusProtoTransformExpression::class;
  protected $transformExpressionDataType = '';

  
  public function setCardinality($cardinality)
  {
    $this->cardinality = $cardinality;
  }
  
  public function getCardinality()
  {
    return $this->cardinality;
  }
  
  public function setDefaultValue(EnterpriseCrmEventbusProtoParameterValueType $defaultValue)
  {
    $this->defaultValue = $defaultValue;
  }
  
  public function getDefaultValue()
  {
    return $this->defaultValue;
  }
  
  public function setFieldType($fieldType)
  {
    $this->fieldType = $fieldType;
  }
  
  public function getFieldType()
  {
    return $this->fieldType;
  }
  
  public function setProtoDefPath($protoDefPath)
  {
    $this->protoDefPath = $protoDefPath;
  }
  
  public function getProtoDefPath()
  {
    return $this->protoDefPath;
  }
  
  public function setReferenceKey($referenceKey)
  {
    $this->referenceKey = $referenceKey;
  }
  
  public function getReferenceKey()
  {
    return $this->referenceKey;
  }
  
  public function setTransformExpression(EnterpriseCrmEventbusProtoTransformExpression $transformExpression)
  {
    $this->transformExpression = $transformExpression;
  }
  
  public function getTransformExpression()
  {
    return $this->transformExpression;
  }
}


class_alias(EnterpriseCrmEventbusProtoField::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoField');
