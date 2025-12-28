<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1KeyValueEntry extends \Google\Model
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


class_alias(GoogleCloudApigeeV1KeyValueEntry::class, 'Google_Service_Apigee_GoogleCloudApigeeV1KeyValueEntry');
