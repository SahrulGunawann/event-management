<?php


namespace Google\Service\ChromePolicy;

class Proto2DescriptorProto extends \Google\Collection
{
  public const VISIBILITY_VISIBILITY_UNSET = 'VISIBILITY_UNSET';
  public const VISIBILITY_VISIBILITY_LOCAL = 'VISIBILITY_LOCAL';
  public const VISIBILITY_VISIBILITY_EXPORT = 'VISIBILITY_EXPORT';
  protected $collection_key = 'oneofDecl';
  protected $enumTypeType = Proto2EnumDescriptorProto::class;
  protected $enumTypeDataType = 'array';
  protected $fieldType = Proto2FieldDescriptorProto::class;
  protected $fieldDataType = 'array';
  
  public $name;
  protected $nestedTypeType = Proto2DescriptorProto::class;
  protected $nestedTypeDataType = 'array';
  protected $oneofDeclType = Proto2OneofDescriptorProto::class;
  protected $oneofDeclDataType = 'array';
  
  public $visibility;

  
  public function setEnumType($enumType)
  {
    $this->enumType = $enumType;
  }
  
  public function getEnumType()
  {
    return $this->enumType;
  }
  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNestedType($nestedType)
  {
    $this->nestedType = $nestedType;
  }
  
  public function getNestedType()
  {
    return $this->nestedType;
  }
  
  public function setOneofDecl($oneofDecl)
  {
    $this->oneofDecl = $oneofDecl;
  }
  
  public function getOneofDecl()
  {
    return $this->oneofDecl;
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


class_alias(Proto2DescriptorProto::class, 'Google_Service_ChromePolicy_Proto2DescriptorProto');
