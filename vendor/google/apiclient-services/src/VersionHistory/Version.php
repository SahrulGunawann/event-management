<?php


namespace Google\Service\VersionHistory;

class Version extends \Google\Model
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


class_alias(Version::class, 'Google_Service_VersionHistory_Version');
