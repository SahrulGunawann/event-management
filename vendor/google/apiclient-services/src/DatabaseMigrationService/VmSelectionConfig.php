<?php


namespace Google\Service\DatabaseMigrationService;

class VmSelectionConfig extends \Google\Model
{
  
  public $vmZone;

  
  public function setVmZone($vmZone)
  {
    $this->vmZone = $vmZone;
  }
  
  public function getVmZone()
  {
    return $this->vmZone;
  }
}


class_alias(VmSelectionConfig::class, 'Google_Service_DatabaseMigrationService_VmSelectionConfig');
