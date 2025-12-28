<?php


namespace Google\Service\ServiceConsumerManagement;

class Field extends \Google\Collection
{
  
  public const CARDINALITY_CARDINALITY_UNKNOWN = 'CARDINALITY_UNKNOWN';
  
  public const CARDINALITY_CARDINALITY_OPTIONAL = 'CARDINALITY_OPTIONAL';
  
  public const CARDINALITY_CARDINALITY_REQUIRED = 'CARDINALITY_REQUIRED';
  
  public const CARDINALITY_CARDINALITY_REPEATED = 'CARDINALITY_REPEATED';
  
  public const KIND_TYPE_UNKNOWN = 'TYPE_UNKNOWN';
  
  public const KIND_TYPE_DOUBLE = 'TYPE_DOUBLE';
  
  public const KIND_TYPE_FLOAT = 'TYPE_FLOAT';
  
  public const KIND_TYPE_INT64 = 'TYPE_INT64';
  
  public const KIND_TYPE_UINT64 = 'TYPE_UINT64';
  
  public const KIND_TYPE_INT32 = 'TYPE_INT32';
  
  public const KIND_TYPE_FIXED64 = 'TYPE_FIXED64';
  
  public const KIND_TYPE_FIXED32 = 'TYPE_FIXED32';
  
  public const KIND_TYPE_BOOL = 'TYPE_BOOL';
  
  public const KIND_TYPE_STRING = 'TYPE_STRING';
  
  public const KIND_TYPE_GROUP = 'TYPE_GROUP';
  
  public const KIND_TYPE_MESSAGE = 'TYPE_MESSAGE';
  
  public const KIND_TYPE_BYTES = 'TYPE_BYTES';
  
  public const KIND_TYPE_UINT32 = 'TYPE_UINT32';
  
  public const KIND_TYPE_ENUM = 'TYPE_ENUM';
  
  public const KIND_TYPE_SFIXED32 = 'TYPE_SFIXED32';
  
  public const KIND_TYPE_SFIXED64 = 'TYPE_SFIXED64';
  
  public const KIND_TYPE_SINT32 = 'TYPE_SINT32';
  
  public const KIND_TYPE_SINT64 = 'TYPE_SINT64';
  protected $collection_key = 'options';
  
  public $cardinality;
  
  public $defaultValue;
  
  public $jsonName;
  
  public $kind;
  
  public $name;
  
  public $number;
  
  public $oneofIndex;
  protected $optionsType = Option::class;
  protected $optionsDataType = 'array';
  
  public $packed;
  
  public $typeUrl;

  
  public function setCardinality($cardinality)
  {
    $this->cardinality = $cardinality;
  }
  
  public function getCardinality()
  {
    return $this->cardinality;
  }
  
  public function setDefaultValue($defaultValue)
  {
    $this->defaultValue = $defaultValue;
  }
  
  public function getDefaultValue()
  {
    return $this->defaultValue;
  }
  
  public function setJsonName($jsonName)
  {
    $this->jsonName = $jsonName;
  }
  
  public function getJsonName()
  {
    return $this->jsonName;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNumber($number)
  {
    $this->number = $number;
  }
  
  public function getNumber()
  {
    return $this->number;
  }
  
  public function setOneofIndex($oneofIndex)
  {
    $this->oneofIndex = $oneofIndex;
  }
  
  public function getOneofIndex()
  {
    return $this->oneofIndex;
  }
  
  public function setOptions($options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setPacked($packed)
  {
    $this->packed = $packed;
  }
  
  public function getPacked()
  {
    return $this->packed;
  }
  
  public function setTypeUrl($typeUrl)
  {
    $this->typeUrl = $typeUrl;
  }
  
  public function getTypeUrl()
  {
    return $this->typeUrl;
  }
}


class_alias(Field::class, 'Google_Service_ServiceConsumerManagement_Field');
