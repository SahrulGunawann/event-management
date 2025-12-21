<?php


namespace Google\Service\MigrationCenterAPI;

class TimeZone extends \Google\Model
{
  
  public $id;
  
  public $version;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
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


class_alias(TimeZone::class, 'Google_Service_MigrationCenterAPI_TimeZone');
