<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoToken extends \Google\Model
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


class_alias(EnterpriseCrmEventbusProtoToken::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoToken');
