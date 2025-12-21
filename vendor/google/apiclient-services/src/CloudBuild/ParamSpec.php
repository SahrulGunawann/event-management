<?php


namespace Google\Service\CloudBuild;

class ParamSpec extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_STRING = 'STRING';
  
  public const TYPE_ARRAY = 'ARRAY';
  
  public const TYPE_OBJECT = 'OBJECT';
  protected $defaultType = ParamValue::class;
  protected $defaultDataType = '';
  
  public $description;
  
  public $name;
  
  public $type;

  
  public function setDefault(ParamValue $default)
  {
    $this->default = $default;
  }
  
  public function getDefault()
  {
    return $this->default;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ParamSpec::class, 'Google_Service_CloudBuild_ParamSpec');
