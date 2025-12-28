<?php


namespace Google\Service\Compute;

class DisplayDevice extends \Google\Model
{
  
  public $enableDisplay;

  
  public function setEnableDisplay($enableDisplay)
  {
    $this->enableDisplay = $enableDisplay;
  }
  
  public function getEnableDisplay()
  {
    return $this->enableDisplay;
  }
}


class_alias(DisplayDevice::class, 'Google_Service_Compute_DisplayDevice');
