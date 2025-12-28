<?php


namespace Google\Service\Container;

class MasterAuthorizedNetworksConfig extends \Google\Collection
{
  protected $collection_key = 'cidrBlocks';
  protected $cidrBlocksType = CidrBlock::class;
  protected $cidrBlocksDataType = 'array';
  
  public $enabled;
  
  public $gcpPublicCidrsAccessEnabled;
  
  public $privateEndpointEnforcementEnabled;

  
  public function setCidrBlocks($cidrBlocks)
  {
    $this->cidrBlocks = $cidrBlocks;
  }
  
  public function getCidrBlocks()
  {
    return $this->cidrBlocks;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setGcpPublicCidrsAccessEnabled($gcpPublicCidrsAccessEnabled)
  {
    $this->gcpPublicCidrsAccessEnabled = $gcpPublicCidrsAccessEnabled;
  }
  
  public function getGcpPublicCidrsAccessEnabled()
  {
    return $this->gcpPublicCidrsAccessEnabled;
  }
  
  public function setPrivateEndpointEnforcementEnabled($privateEndpointEnforcementEnabled)
  {
    $this->privateEndpointEnforcementEnabled = $privateEndpointEnforcementEnabled;
  }
  
  public function getPrivateEndpointEnforcementEnabled()
  {
    return $this->privateEndpointEnforcementEnabled;
  }
}


class_alias(MasterAuthorizedNetworksConfig::class, 'Google_Service_Container_MasterAuthorizedNetworksConfig');
