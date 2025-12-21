<?php


namespace Google\Service\ChromePolicy;

class Proto2FieldDescriptorProto extends \Google\Model
{
  
  public const LABEL_LABEL_OPTIONAL = 'LABEL_OPTIONAL';
  public const LABEL_LABEL_REPEATED = 'LABEL_REPEATED';
  
  public const LABEL_LABEL_REQUIRED = 'LABEL_REQUIRED';
  
  public const TYPE_TYPE_DOUBLE = 'TYPE_DOUBLE';
  public const TYPE_TYPE_FLOAT = 'TYPE_FLOAT';
  
  public const TYPE_TYPE_INT64 = 'TYPE_INT64';
  public const TYPE_TYPE_UINT64 = 'TYPE_UINT64';
  
  public const TYPE_TYPE_INT32 = 'TYPE_INT32';
  public const TYPE_TYPE_FIXED64 = 'TYPE_FIXED64';
  public const TYPE_TYPE_FIXED32 = 'TYPE_FIXED32';
  public const TYPE_TYPE_BOOL = 'TYPE_BOOL';
  public const TYPE_TYPE_STRING = 'TYPE_STRING';
  
  public const TYPE_TYPE_GROUP = 'TYPE_GROUP';
  
  public const TYPE_TYPE_MESSAGE = 'TYPE_MESSAGE';
  
  public const TYPE_TYPE_BYTES = 'TYPE_BYTES';
  public const TYPE_TYPE_UINT32 = 'TYPE_UINT32';
  public const TYPE_TYPE_ENUM = 'TYPE_ENUM';
  public const TYPE_TYPE_SFIXED32 = 'TYPE_SFIXED32';
  public const TYPE_TYPE_SFIXED64 = 'TYPE_SFIXED64';
  
  public const TYPE_TYPE_SINT32 = 'TYPE_SINT32';
  
  public const TYPE_TYPE_SINT64 = 'TYPE_SINT64';
  
  public $defaultValue;
  
  public $jsonName;
  
  public $label;
  
  public $name;
  
  public $number;
  
  public $oneofIndex;
  
  public $proto3Optional;
  
  public $type;
  
  public $typeName;

  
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
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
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
  
  public function setProto3Optional($proto3Optional)
  {
    $this->proto3Optional = $proto3Optional;
  }
  
  public function getProto3Optional()
  {
    return $this->proto3Optional;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setTypeName($typeName)
  {
    $this->typeName = $typeName;
  }
  
  public function getTypeName()
  {
    return $this->typeName;
  }
}


class_alias(Proto2FieldDescriptorProto::class, 'Google_Service_ChromePolicy_Proto2FieldDescriptorProto');
