<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminIslandModeCidrConfig extends \Google\Collection
{
  protected $collection_key = 'serviceAddressCidrBlocks';
  
  public $podAddressCidrBlocks;
  
  public $serviceAddressCidrBlocks;

  
  public function setPodAddressCidrBlocks($podAddressCidrBlocks)
  {
    $this->podAddressCidrBlocks = $podAddressCidrBlocks;
  }
  
  public function getPodAddressCidrBlocks()
  {
    return $this->podAddressCidrBlocks;
  }
  
  public function setServiceAddressCidrBlocks($serviceAddressCidrBlocks)
  {
    $this->serviceAddressCidrBlocks = $serviceAddressCidrBlocks;
  }
  
  public function getServiceAddressCidrBlocks()
  {
    return $this->serviceAddressCidrBlocks;
  }
}


class_alias(BareMetalAdminIslandModeCidrConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminIslandModeCidrConfig');
