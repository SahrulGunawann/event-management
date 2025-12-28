<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Keystore extends \Google\Collection
{
  protected $collection_key = 'aliases';
  
  public $aliases;
  
  public $name;

  
  public function setAliases($aliases)
  {
    $this->aliases = $aliases;
  }
  
  public function getAliases()
  {
    return $this->aliases;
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


class_alias(GoogleCloudApigeeV1Keystore::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Keystore');
