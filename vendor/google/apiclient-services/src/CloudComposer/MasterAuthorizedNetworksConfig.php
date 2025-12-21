<?php


namespace Google\Service\CloudComposer;

class MasterAuthorizedNetworksConfig extends \Google\Collection
{
  protected $collection_key = 'cidrBlocks';
  protected $cidrBlocksType = CidrBlock::class;
  protected $cidrBlocksDataType = 'array';
  
  public $enabled;

  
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
}


class_alias(MasterAuthorizedNetworksConfig::class, 'Google_Service_CloudComposer_MasterAuthorizedNetworksConfig');
