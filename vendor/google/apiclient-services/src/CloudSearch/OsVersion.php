<?php


namespace Google\Service\CloudSearch;

class OsVersion extends \Google\Model
{
  
  public $majorVersion;
  
  public $minorVersion;
  
  public $tertiaryVersion;

  
  public function setMajorVersion($majorVersion)
  {
    $this->majorVersion = $majorVersion;
  }
  
  public function getMajorVersion()
  {
    return $this->majorVersion;
  }
  
  public function setMinorVersion($minorVersion)
  {
    $this->minorVersion = $minorVersion;
  }
  
  public function getMinorVersion()
  {
    return $this->minorVersion;
  }
  
  public function setTertiaryVersion($tertiaryVersion)
  {
    $this->tertiaryVersion = $tertiaryVersion;
  }
  
  public function getTertiaryVersion()
  {
    return $this->tertiaryVersion;
  }
}


class_alias(OsVersion::class, 'Google_Service_CloudSearch_OsVersion');
