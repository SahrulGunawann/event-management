<?php


namespace Google\Service\CloudBuild;

class ArtifactObjects extends \Google\Collection
{
  protected $collection_key = 'paths';
  
  public $location;
  
  public $paths;
  protected $timingType = TimeSpan::class;
  protected $timingDataType = '';

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setPaths($paths)
  {
    $this->paths = $paths;
  }
  
  public function getPaths()
  {
    return $this->paths;
  }
  
  public function setTiming(TimeSpan $timing)
  {
    $this->timing = $timing;
  }
  
  public function getTiming()
  {
    return $this->timing;
  }
}


class_alias(ArtifactObjects::class, 'Google_Service_CloudBuild_ArtifactObjects');
