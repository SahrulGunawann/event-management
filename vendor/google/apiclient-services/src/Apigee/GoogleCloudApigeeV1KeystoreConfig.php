<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1KeystoreConfig extends \Google\Collection
{
  protected $collection_key = 'aliases';
  protected $aliasesType = GoogleCloudApigeeV1AliasRevisionConfig::class;
  protected $aliasesDataType = 'array';
  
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


class_alias(GoogleCloudApigeeV1KeystoreConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1KeystoreConfig');
