<?php


namespace Google\Service\CloudAsset;

class WindowsQuickFixEngineeringPackage extends \Google\Model
{
  
  public $caption;
  
  public $description;
  
  public $hotFixId;
  
  public $installTime;

  
  public function setCaption($caption)
  {
    $this->caption = $caption;
  }
  
  public function getCaption()
  {
    return $this->caption;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setHotFixId($hotFixId)
  {
    $this->hotFixId = $hotFixId;
  }
  
  public function getHotFixId()
  {
    return $this->hotFixId;
  }
  
  public function setInstallTime($installTime)
  {
    $this->installTime = $installTime;
  }
  
  public function getInstallTime()
  {
    return $this->installTime;
  }
}


class_alias(WindowsQuickFixEngineeringPackage::class, 'Google_Service_CloudAsset_WindowsQuickFixEngineeringPackage');
