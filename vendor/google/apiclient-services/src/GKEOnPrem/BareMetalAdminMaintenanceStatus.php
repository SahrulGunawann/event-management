<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminMaintenanceStatus extends \Google\Model
{
  protected $machineDrainStatusType = BareMetalAdminMachineDrainStatus::class;
  protected $machineDrainStatusDataType = '';

  
  public function setMachineDrainStatus(BareMetalAdminMachineDrainStatus $machineDrainStatus)
  {
    $this->machineDrainStatus = $machineDrainStatus;
  }
  
  public function getMachineDrainStatus()
  {
    return $this->machineDrainStatus;
  }
}


class_alias(BareMetalAdminMaintenanceStatus::class, 'Google_Service_GKEOnPrem_BareMetalAdminMaintenanceStatus');
