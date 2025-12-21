<?php


namespace Google\Service\OracleDatabase;

class MinorVersion extends \Google\Model
{
  
  public $gridImageId;
  
  public $name;
  
  public $version;

  
  public function setGridImageId($gridImageId)
  {
    $this->gridImageId = $gridImageId;
  }
  
  public function getGridImageId()
  {
    return $this->gridImageId;
  }
  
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


class_alias(MinorVersion::class, 'Google_Service_OracleDatabase_MinorVersion');
