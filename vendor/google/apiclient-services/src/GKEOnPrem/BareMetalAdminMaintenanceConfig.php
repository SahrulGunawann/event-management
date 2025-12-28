<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminMaintenanceConfig extends \Google\Collection
{
  protected $collection_key = 'maintenanceAddressCidrBlocks';
  
  public $maintenanceAddressCidrBlocks;

  
  public function setMaintenanceAddressCidrBlocks($maintenanceAddressCidrBlocks)
  {
    $this->maintenanceAddressCidrBlocks = $maintenanceAddressCidrBlocks;
  }
  
  public function getMaintenanceAddressCidrBlocks()
  {
    return $this->maintenanceAddressCidrBlocks;
  }
}


class_alias(BareMetalAdminMaintenanceConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminMaintenanceConfig');
