<?php


namespace Google\Service\OracleDatabase;

class PluggableDatabase extends \Google\Model
{
  
  public $createTime;
  
  public $name;
  
  public $ociUrl;
  protected $propertiesType = PluggableDatabaseProperties::class;
  protected $propertiesDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOciUrl($ociUrl)
  {
    $this->ociUrl = $ociUrl;
  }
  
  public function getOciUrl()
  {
    return $this->ociUrl;
  }
  
  public function setProperties(PluggableDatabaseProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(PluggableDatabase::class, 'Google_Service_OracleDatabase_PluggableDatabase');
