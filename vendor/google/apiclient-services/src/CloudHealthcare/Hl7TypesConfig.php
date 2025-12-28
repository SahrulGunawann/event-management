<?php


namespace Google\Service\CloudHealthcare;

class Hl7TypesConfig extends \Google\Collection
{
  protected $collection_key = 'version';
  protected $typeType = Type::class;
  protected $typeDataType = 'array';
  protected $versionType = VersionSource::class;
  protected $versionDataType = 'array';

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(Hl7TypesConfig::class, 'Google_Service_CloudHealthcare_Hl7TypesConfig');
