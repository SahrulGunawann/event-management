<?php


namespace Google\Service\OracleDatabase;

class GiVersion extends \Google\Model
{
  
  public $name;
  
  public $version;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(GiVersion::class, 'Google_Service_OracleDatabase_GiVersion');
