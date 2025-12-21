<?php


namespace Google\Service\VMMigrationService;

class AvailableUpdates extends \Google\Model
{
  protected $inPlaceUpdateType = ApplianceVersion::class;
  protected $inPlaceUpdateDataType = '';
  protected $newDeployableApplianceType = ApplianceVersion::class;
  protected $newDeployableApplianceDataType = '';

  
  public function setInPlaceUpdate(ApplianceVersion $inPlaceUpdate)
  {
    $this->inPlaceUpdate = $inPlaceUpdate;
  }
  
  public function getInPlaceUpdate()
  {
    return $this->inPlaceUpdate;
  }
  
  public function setNewDeployableAppliance(ApplianceVersion $newDeployableAppliance)
  {
    $this->newDeployableAppliance = $newDeployableAppliance;
  }
  
  public function getNewDeployableAppliance()
  {
    return $this->newDeployableAppliance;
  }
}


class_alias(AvailableUpdates::class, 'Google_Service_VMMigrationService_AvailableUpdates');
