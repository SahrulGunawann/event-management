<?php


namespace Google\Service\Playdeveloperreporting;

class GoogleTypeTimeZone extends \Google\Model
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


class_alias(GoogleTypeTimeZone::class, 'Google_Service_Playdeveloperreporting_GoogleTypeTimeZone');
