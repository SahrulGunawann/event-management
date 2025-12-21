<?php


namespace Google\Service\CloudRedis;

class Compliance extends \Google\Model
{
  
  public $standard;
  
  public $version;

  
  public function setStandard($standard)
  {
    $this->standard = $standard;
  }
  
  public function getStandard()
  {
    return $this->standard;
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


class_alias(Compliance::class, 'Google_Service_CloudRedis_Compliance');
