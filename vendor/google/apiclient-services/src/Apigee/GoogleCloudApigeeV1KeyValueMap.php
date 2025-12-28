<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1KeyValueMap extends \Google\Model
{
  
  public $encrypted;
  
  public $maskedValues;
  
  public $name;

  
  public function setEncrypted($encrypted)
  {
    $this->encrypted = $encrypted;
  }
  
  public function getEncrypted()
  {
    return $this->encrypted;
  }
  
  public function setMaskedValues($maskedValues)
  {
    $this->maskedValues = $maskedValues;
  }
  
  public function getMaskedValues()
  {
    return $this->maskedValues;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudApigeeV1KeyValueMap::class, 'Google_Service_Apigee_GoogleCloudApigeeV1KeyValueMap');
