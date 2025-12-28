<?php


namespace Google\Service\Directory;

class BacklightInfo extends \Google\Model
{
  
  public $brightness;
  
  public $maxBrightness;
  
  public $path;

  
  public function setBrightness($brightness)
  {
    $this->brightness = $brightness;
  }
  
  public function getBrightness()
  {
    return $this->brightness;
  }
  
  public function setMaxBrightness($maxBrightness)
  {
    $this->maxBrightness = $maxBrightness;
  }
  
  public function getMaxBrightness()
  {
    return $this->maxBrightness;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(BacklightInfo::class, 'Google_Service_Directory_BacklightInfo');
