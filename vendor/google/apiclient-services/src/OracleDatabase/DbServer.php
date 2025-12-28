<?php


namespace Google\Service\OracleDatabase;

class DbServer extends \Google\Model
{
  
  public $displayName;
  
  public $name;
  protected $propertiesType = DbServerProperties::class;
  protected $propertiesDataType = '';

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProperties(DbServerProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(DbServer::class, 'Google_Service_OracleDatabase_DbServer');
