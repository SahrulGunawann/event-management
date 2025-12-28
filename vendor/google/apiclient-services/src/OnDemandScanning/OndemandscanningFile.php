<?php


namespace Google\Service\OnDemandScanning;

class OndemandscanningFile extends \Google\Model
{
  
  public $digest;
  
  public $name;

  
  public function setDigest($digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(OndemandscanningFile::class, 'Google_Service_OnDemandScanning_OndemandscanningFile');
