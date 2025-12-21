<?php


namespace Google\Service\ContainerAnalysis;

class Location extends \Google\Model
{
  
  public $cpeUri;
  
  public $path;
  protected $versionType = Version::class;
  protected $versionDataType = '';

  
  public function setCpeUri($cpeUri)
  {
    $this->cpeUri = $cpeUri;
  }
  
  public function getCpeUri()
  {
    return $this->cpeUri;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setVersion(Version $version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(Location::class, 'Google_Service_ContainerAnalysis_Location');
