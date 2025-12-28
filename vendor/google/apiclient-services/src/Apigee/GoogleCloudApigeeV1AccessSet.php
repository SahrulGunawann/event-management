<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1AccessSet extends \Google\Model
{
  
  public $name;
  
  public $success;
  
  public $value;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSuccess($success)
  {
    $this->success = $success;
  }
  
  public function getSuccess()
  {
    return $this->success;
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


class_alias(GoogleCloudApigeeV1AccessSet::class, 'Google_Service_Apigee_GoogleCloudApigeeV1AccessSet');
