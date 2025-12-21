<?php


namespace Google\Service\AndroidManagement;

class WipeAction extends \Google\Model
{
  
  public $preserveFrp;
  
  public $wipeAfterDays;

  
  public function setPreserveFrp($preserveFrp)
  {
    $this->preserveFrp = $preserveFrp;
  }
  
  public function getPreserveFrp()
  {
    return $this->preserveFrp;
  }
  
  public function setWipeAfterDays($wipeAfterDays)
  {
    $this->wipeAfterDays = $wipeAfterDays;
  }
  
  public function getWipeAfterDays()
  {
    return $this->wipeAfterDays;
  }
}


class_alias(WipeAction::class, 'Google_Service_AndroidManagement_WipeAction');
