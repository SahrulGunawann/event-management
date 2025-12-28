<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Label extends \Google\Model
{
  
  public $name;
  
  public $value;

  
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
}


class_alias(GoogleCloudSecuritycenterV2Label::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Label');
