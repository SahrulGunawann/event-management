<?php


namespace Google\Service\GKEOnPrem;

class Version extends \Google\Model
{
  
  public $count;
  
  public $version;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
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


class_alias(Version::class, 'Google_Service_GKEOnPrem_Version');
