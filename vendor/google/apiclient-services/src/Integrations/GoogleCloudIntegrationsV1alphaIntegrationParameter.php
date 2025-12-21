<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaIntegrationParameter extends \Google\Model
{
  
  public const DATA_TYPE_INTEGRATION_PARAMETER_DATA_TYPE_UNSPECIFIED = 'INTEGRATION_PARAMETER_DATA_TYPE_UNSPECIFIED';
  
  public const DATA_TYPE_STRING_VALUE = 'STRING_VALUE';
  
  public const DATA_TYPE_INT_VALUE = 'INT_VALUE';
  
  public const DATA_TYPE_DOUBLE_VALUE = 'DOUBLE_VALUE';
  
  public const DATA_TYPE_BOOLEAN_VALUE = 'BOOLEAN_VALUE';
  
  public const DATA_TYPE_STRING_ARRAY = 'STRING_ARRAY';
  
  public const DATA_TYPE_INT_ARRAY = 'INT_ARRAY';
  
  public const DATA_TYPE_DOUBLE_ARRAY = 'DOUBLE_ARRAY';
  
  public const DATA_TYPE_BOOLEAN_ARRAY = 'BOOLEAN_ARRAY';
  
  public const DATA_TYPE_JSON_VALUE = 'JSON_VALUE';
  
  public const DATA_TYPE_PROTO_VALUE = 'PROTO_VALUE';
  
  public const DATA_TYPE_PROTO_ARRAY = 'PROTO_ARRAY';
  
  public const DATA_TYPE_NON_SERIALIZABLE_OBJECT = 'NON_SERIALIZABLE_OBJECT';
  
  public const DATA_TYPE_PROTO_ENUM = 'PROTO_ENUM';
  
  public const DATA_TYPE_SERIALIZED_OBJECT_VALUE = 'SERIALIZED_OBJECT_VALUE';
  
  public const DATA_TYPE_PROTO_ENUM_ARRAY = 'PROTO_ENUM_ARRAY';
  
  public const DATA_TYPE_BYTES = 'BYTES';
  
  public const DATA_TYPE_BYTES_ARRAY = 'BYTES_ARRAY';
  
  public const INPUT_OUTPUT_TYPE_IN_OUT_TYPE_UNSPECIFIED = 'IN_OUT_TYPE_UNSPECIFIED';
  
  public const INPUT_OUTPUT_TYPE_IN = 'IN';
  
  public const INPUT_OUTPUT_TYPE_OUT = 'OUT';
  
  public const INPUT_OUTPUT_TYPE_IN_OUT = 'IN_OUT';
  
  public $containsLargeData;
  
  public $dataType;
  protected $defaultValueType = GoogleCloudIntegrationsV1alphaValueType::class;
  protected $defaultValueDataType = '';
  
  public $description;
  
  public $displayName;
  
  public $inputOutputType;
  
  public $isTransient;
  
  public $jsonSchema;
  
  public $key;
  
  public $masked;
  
  public $producer;
  
  public $searchable;

  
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
  
  public function setDefaultValue(GoogleCloudIntegrationsV1alphaValueType $defaultValue)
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
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setInputOutputType($inputOutputType)
  {
    $this->inputOutputType = $inputOutputType;
  }
  
  public function getInputOutputType()
  {
    return $this->inputOutputType;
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
  
  public function setMasked($masked)
  {
    $this->masked = $masked;
  }
  
  public function getMasked()
  {
    return $this->masked;
  }
  
  public function setProducer($producer)
  {
    $this->producer = $producer;
  }
  
  public function getProducer()
  {
    return $this->producer;
  }
  
  public function setSearchable($searchable)
  {
    $this->searchable = $searchable;
  }
  
  public function getSearchable()
  {
    return $this->searchable;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaIntegrationParameter::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaIntegrationParameter');
