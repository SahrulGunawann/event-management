<?php


namespace Google\Service\ChromePolicy;

class Proto2EnumDescriptorProto extends \Google\Collection
{
  public const VISIBILITY_VISIBILITY_UNSET = 'VISIBILITY_UNSET';
  public const VISIBILITY_VISIBILITY_LOCAL = 'VISIBILITY_LOCAL';
  public const VISIBILITY_VISIBILITY_EXPORT = 'VISIBILITY_EXPORT';
  protected $collection_key = 'value';
  
  public $name;
  protected $valueType = Proto2EnumValueDescriptorProto::class;
  protected $valueDataType = 'array';
  
  public $visibility;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
  
  public function setVisibility($visibility)
  {
    $this->visibility = $visibility;
  }
  
  public function getVisibility()
  {
    return $this->visibility;
  }
}


class_alias(Proto2EnumDescriptorProto::class, 'Google_Service_ChromePolicy_Proto2EnumDescriptorProto');
