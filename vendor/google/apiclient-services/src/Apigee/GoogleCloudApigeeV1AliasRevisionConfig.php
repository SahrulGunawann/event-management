<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1AliasRevisionConfig extends \Google\Model
{
  
  public const TYPE_ALIAS_TYPE_UNSPECIFIED = 'ALIAS_TYPE_UNSPECIFIED';
  
  public const TYPE_CERT = 'CERT';
  
  public const TYPE_KEY_CERT = 'KEY_CERT';
  
  public $location;
  
  public $name;
  
  public $type;

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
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


class_alias(GoogleCloudApigeeV1AliasRevisionConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1AliasRevisionConfig');
