<?php


namespace Google\Service\Eventarc;

class CloudRun extends \Google\Model
{
  
  public $path;
  
  public $region;
  
  public $service;

  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(CloudRun::class, 'Google_Service_Eventarc_CloudRun');
