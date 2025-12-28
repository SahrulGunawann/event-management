<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TouchScreenDevice extends \Google\Model
{
  
  public $displayName;
  
  public $stylusCapable;
  
  public $touchPointCount;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setStylusCapable($stylusCapable)
  {
    $this->stylusCapable = $stylusCapable;
  }
  
  public function getStylusCapable()
  {
    return $this->stylusCapable;
  }
  
  public function setTouchPointCount($touchPointCount)
  {
    $this->touchPointCount = $touchPointCount;
  }
  
  public function getTouchPointCount()
  {
    return $this->touchPointCount;
  }
}


class_alias(GoogleChromeManagementV1TouchScreenDevice::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TouchScreenDevice');
