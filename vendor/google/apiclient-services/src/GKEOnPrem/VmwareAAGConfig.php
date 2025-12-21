<?php


namespace Google\Service\GKEOnPrem;

class VmwareAAGConfig extends \Google\Model
{
  
  public $aagConfigDisabled;

  
  public function setAagConfigDisabled($aagConfigDisabled)
  {
    $this->aagConfigDisabled = $aagConfigDisabled;
  }
  
  public function getAagConfigDisabled()
  {
    return $this->aagConfigDisabled;
  }
}


class_alias(VmwareAAGConfig::class, 'Google_Service_GKEOnPrem_VmwareAAGConfig');
