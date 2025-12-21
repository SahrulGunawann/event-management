<?php


namespace Google\Service\ChromePolicy;

class Proto2FileDescriptorProto extends \Google\Collection
{
  protected $collection_key = 'optionDependency';
  
  public $editionDeprecated;
  protected $enumTypeType = Proto2EnumDescriptorProto::class;
  protected $enumTypeDataType = 'array';
  protected $messageTypeType = Proto2DescriptorProto::class;
  protected $messageTypeDataType = 'array';
  
  public $name;
  
  public $optionDependency;
  
  public $package;
  
  public $syntax;

  
  public function setEditionDeprecated($editionDeprecated)
  {
    $this->editionDeprecated = $editionDeprecated;
  }
  
  public function getEditionDeprecated()
  {
    return $this->editionDeprecated;
  }
  
  public function setEnumType($enumType)
  {
    $this->enumType = $enumType;
  }
  
  public function getEnumType()
  {
    return $this->enumType;
  }
  
  public function setMessageType($messageType)
  {
    $this->messageType = $messageType;
  }
  
  public function getMessageType()
  {
    return $this->messageType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptionDependency($optionDependency)
  {
    $this->optionDependency = $optionDependency;
  }
  
  public function getOptionDependency()
  {
    return $this->optionDependency;
  }
  
  public function setPackage($package)
  {
    $this->package = $package;
  }
  
  public function getPackage()
  {
    return $this->package;
  }
  
  public function setSyntax($syntax)
  {
    $this->syntax = $syntax;
  }
  
  public function getSyntax()
  {
    return $this->syntax;
  }
}


class_alias(Proto2FileDescriptorProto::class, 'Google_Service_ChromePolicy_Proto2FileDescriptorProto');
