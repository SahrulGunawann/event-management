<?php


namespace Google\Service\CloudRun;

class EnvVar extends \Google\Model
{
  
  public $name;
  
  public $value;
  protected $valueFromType = EnvVarSource::class;
  protected $valueFromDataType = '';

  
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
  
  public function setValueFrom(EnvVarSource $valueFrom)
  {
    $this->valueFrom = $valueFrom;
  }
  
  public function getValueFrom()
  {
    return $this->valueFrom;
  }
}


class_alias(EnvVar::class, 'Google_Service_CloudRun_EnvVar');
