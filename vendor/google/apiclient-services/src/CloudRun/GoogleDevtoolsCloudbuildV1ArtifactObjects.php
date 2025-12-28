<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1ArtifactObjects extends \Google\Collection
{
  protected $collection_key = 'paths';
  
  public $location;
  
  public $paths;
  protected $timingType = GoogleDevtoolsCloudbuildV1TimeSpan::class;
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
  
  public function setTiming(GoogleDevtoolsCloudbuildV1TimeSpan $timing)
  {
    $this->timing = $timing;
  }
  
  public function getTiming()
  {
    return $this->timing;
  }
}


class_alias(GoogleDevtoolsCloudbuildV1ArtifactObjects::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1ArtifactObjects');
