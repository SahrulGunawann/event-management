<?php


namespace Google\Service\SecurityCommandCenter;

class EnvironmentVariable extends \Google\Model
{
  
  public $name;
  
  public $val;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setVal($val)
  {
    $this->val = $val;
  }
  
  public function getVal()
  {
    return $this->val;
  }
}


class_alias(EnvironmentVariable::class, 'Google_Service_SecurityCommandCenter_EnvironmentVariable');
