<?php


namespace Google\Service\GKEOnPrem;

class BareMetalMaintenanceStatus extends \Google\Model
{
  protected $machineDrainStatusType = BareMetalMachineDrainStatus::class;
  protected $machineDrainStatusDataType = '';

  
  public function setMachineDrainStatus(BareMetalMachineDrainStatus $machineDrainStatus)
  {
    $this->machineDrainStatus = $machineDrainStatus;
  }
  
  public function getMachineDrainStatus()
  {
    return $this->machineDrainStatus;
  }
}


class_alias(BareMetalMaintenanceStatus::class, 'Google_Service_GKEOnPrem_BareMetalMaintenanceStatus');
