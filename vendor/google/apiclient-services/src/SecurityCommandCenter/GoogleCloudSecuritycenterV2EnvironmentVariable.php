<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2EnvironmentVariable extends \Google\Model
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


class_alias(GoogleCloudSecuritycenterV2EnvironmentVariable::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2EnvironmentVariable');
