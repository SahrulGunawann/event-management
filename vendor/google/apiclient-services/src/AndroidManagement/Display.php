<?php


namespace Google\Service\AndroidManagement;

class Display extends \Google\Model
{
  
  public const STATE_DISPLAY_STATE_UNSPECIFIED = 'DISPLAY_STATE_UNSPECIFIED';
  
  public const STATE_OFF = 'OFF';
  
  public const STATE_ON = 'ON';
  
  public const STATE_DOZE = 'DOZE';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  
  public $density;
  
  public $displayId;
  
  public $height;
  
  public $name;
  
  public $refreshRate;
  
  public $state;
  
  public $width;

  
  public function setDensity($density)
  {
    $this->density = $density;
  }
  
  public function getDensity()
  {
    return $this->density;
  }
  
  public function setDisplayId($displayId)
  {
    $this->displayId = $displayId;
  }
  
  public function getDisplayId()
  {
    return $this->displayId;
  }
  
  public function setHeight($height)
  {
    $this->height = $height;
  }
  
  public function getHeight()
  {
    return $this->height;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRefreshRate($refreshRate)
  {
    $this->refreshRate = $refreshRate;
  }
  
  public function getRefreshRate()
  {
    return $this->refreshRate;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setWidth($width)
  {
    $this->width = $width;
  }
  
  public function getWidth()
  {
    return $this->width;
  }
}


class_alias(Display::class, 'Google_Service_AndroidManagement_Display');
