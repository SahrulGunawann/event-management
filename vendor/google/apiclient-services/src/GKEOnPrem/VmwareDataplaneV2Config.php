<?php


namespace Google\Service\GKEOnPrem;

class VmwareDataplaneV2Config extends \Google\Model
{
  
  public $advancedNetworking;
  
  public $dataplaneV2Enabled;
  
  public $forwardMode;
  
  public $windowsDataplaneV2Enabled;

  
  public function setAdvancedNetworking($advancedNetworking)
  {
    $this->advancedNetworking = $advancedNetworking;
  }
  
  public function getAdvancedNetworking()
  {
    return $this->advancedNetworking;
  }
  
  public function setDataplaneV2Enabled($dataplaneV2Enabled)
  {
    $this->dataplaneV2Enabled = $dataplaneV2Enabled;
  }
  
  public function getDataplaneV2Enabled()
  {
    return $this->dataplaneV2Enabled;
  }
  
  public function setForwardMode($forwardMode)
  {
    $this->forwardMode = $forwardMode;
  }
  
  public function getForwardMode()
  {
    return $this->forwardMode;
  }
  
  public function setWindowsDataplaneV2Enabled($windowsDataplaneV2Enabled)
  {
    $this->windowsDataplaneV2Enabled = $windowsDataplaneV2Enabled;
  }
  
  public function getWindowsDataplaneV2Enabled()
  {
    return $this->windowsDataplaneV2Enabled;
  }
}


class_alias(VmwareDataplaneV2Config::class, 'Google_Service_GKEOnPrem_VmwareDataplaneV2Config');
