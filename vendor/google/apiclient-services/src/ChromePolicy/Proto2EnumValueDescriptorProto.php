<?php


namespace Google\Service\ChromePolicy;

class Proto2EnumValueDescriptorProto extends \Google\Model
{
  
  public $name;
  
  public $number;

  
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
}


class_alias(Proto2EnumValueDescriptorProto::class, 'Google_Service_ChromePolicy_Proto2EnumValueDescriptorProto');
