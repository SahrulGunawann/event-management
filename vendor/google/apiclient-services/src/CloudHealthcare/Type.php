<?php


namespace Google\Service\CloudHealthcare;

class Type extends \Google\Collection
{
  
  public const PRIMITIVE_PRIMITIVE_UNSPECIFIED = 'PRIMITIVE_UNSPECIFIED';
  
  public const PRIMITIVE_STRING = 'STRING';
  
  public const PRIMITIVE_VARIES = 'VARIES';
  
  public const PRIMITIVE_UNESCAPED_STRING = 'UNESCAPED_STRING';
  protected $collection_key = 'fields';
  protected $fieldsType = Field::class;
  protected $fieldsDataType = 'array';
  
  public $name;
  
  public $primitive;

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrimitive($primitive)
  {
    $this->primitive = $primitive;
  }
  
  public function getPrimitive()
  {
    return $this->primitive;
  }
}


class_alias(Type::class, 'Google_Service_CloudHealthcare_Type');
