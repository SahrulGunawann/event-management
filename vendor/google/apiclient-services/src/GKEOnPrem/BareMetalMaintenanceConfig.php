<?php


namespace Google\Service\GKEOnPrem;

class BareMetalMaintenanceConfig extends \Google\Collection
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


class_alias(BareMetalMaintenanceConfig::class, 'Google_Service_GKEOnPrem_BareMetalMaintenanceConfig');
