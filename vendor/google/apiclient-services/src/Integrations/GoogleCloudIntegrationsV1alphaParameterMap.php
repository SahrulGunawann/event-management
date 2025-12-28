<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaParameterMap extends \Google\Collection
{
  
  public const KEY_TYPE_INTEGRATION_PARAMETER_DATA_TYPE_UNSPECIFIED = 'INTEGRATION_PARAMETER_DATA_TYPE_UNSPECIFIED';
  
  public const KEY_TYPE_STRING_VALUE = 'STRING_VALUE';
  
  public const KEY_TYPE_INT_VALUE = 'INT_VALUE';
  
  public const KEY_TYPE_DOUBLE_VALUE = 'DOUBLE_VALUE';
  
  public const KEY_TYPE_BOOLEAN_VALUE = 'BOOLEAN_VALUE';
  
  public const KEY_TYPE_STRING_ARRAY = 'STRING_ARRAY';
  
  public const KEY_TYPE_INT_ARRAY = 'INT_ARRAY';
  
  public const KEY_TYPE_DOUBLE_ARRAY = 'DOUBLE_ARRAY';
  
  public const KEY_TYPE_BOOLEAN_ARRAY = 'BOOLEAN_ARRAY';
  
  public const KEY_TYPE_JSON_VALUE = 'JSON_VALUE';
  
  public const KEY_TYPE_PROTO_VALUE = 'PROTO_VALUE';
  
  public const KEY_TYPE_PROTO_ARRAY = 'PROTO_ARRAY';
  
  public const KEY_TYPE_NON_SERIALIZABLE_OBJECT = 'NON_SERIALIZABLE_OBJECT';
  
  public const KEY_TYPE_PROTO_ENUM = 'PROTO_ENUM';
  
  public const KEY_TYPE_SERIALIZED_OBJECT_VALUE = 'SERIALIZED_OBJECT_VALUE';
  
  public const KEY_TYPE_PROTO_ENUM_ARRAY = 'PROTO_ENUM_ARRAY';
  
  public const KEY_TYPE_BYTES = 'BYTES';
  
  public const KEY_TYPE_BYTES_ARRAY = 'BYTES_ARRAY';
  
  public const VALUE_TYPE_INTEGRATION_PARAMETER_DATA_TYPE_UNSPECIFIED = 'INTEGRATION_PARAMETER_DATA_TYPE_UNSPECIFIED';
  
  public const VALUE_TYPE_STRING_VALUE = 'STRING_VALUE';
  
  public const VALUE_TYPE_INT_VALUE = 'INT_VALUE';
  
  public const VALUE_TYPE_DOUBLE_VALUE = 'DOUBLE_VALUE';
  
  public const VALUE_TYPE_BOOLEAN_VALUE = 'BOOLEAN_VALUE';
  
  public const VALUE_TYPE_STRING_ARRAY = 'STRING_ARRAY';
  
  public const VALUE_TYPE_INT_ARRAY = 'INT_ARRAY';
  
  public const VALUE_TYPE_DOUBLE_ARRAY = 'DOUBLE_ARRAY';
  
  public const VALUE_TYPE_BOOLEAN_ARRAY = 'BOOLEAN_ARRAY';
  
  public const VALUE_TYPE_JSON_VALUE = 'JSON_VALUE';
  
  public const VALUE_TYPE_PROTO_VALUE = 'PROTO_VALUE';
  
  public const VALUE_TYPE_PROTO_ARRAY = 'PROTO_ARRAY';
  
  public const VALUE_TYPE_NON_SERIALIZABLE_OBJECT = 'NON_SERIALIZABLE_OBJECT';
  
  public const VALUE_TYPE_PROTO_ENUM = 'PROTO_ENUM';
  
  public const VALUE_TYPE_SERIALIZED_OBJECT_VALUE = 'SERIALIZED_OBJECT_VALUE';
  
  public const VALUE_TYPE_PROTO_ENUM_ARRAY = 'PROTO_ENUM_ARRAY';
  
  public const VALUE_TYPE_BYTES = 'BYTES';
  
  public const VALUE_TYPE_BYTES_ARRAY = 'BYTES_ARRAY';
  protected $collection_key = 'entries';
  protected $entriesType = GoogleCloudIntegrationsV1alphaParameterMapEntry::class;
  protected $entriesDataType = 'array';
  
  public $keyType;
  
  public $valueType;

  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
  
  public function setKeyType($keyType)
  {
    $this->keyType = $keyType;
  }
  
  public function getKeyType()
  {
    return $this->keyType;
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


class_alias(GoogleCloudIntegrationsV1alphaParameterMap::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaParameterMap');
