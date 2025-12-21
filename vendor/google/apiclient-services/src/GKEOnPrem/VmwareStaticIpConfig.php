<?php


namespace Google\Service\GKEOnPrem;

class VmwareStaticIpConfig extends \Google\Collection
{
  protected $collection_key = 'ipBlocks';
  protected $ipBlocksType = VmwareIpBlock::class;
  protected $ipBlocksDataType = 'array';

  
  public function setIpBlocks($ipBlocks)
  {
    $this->ipBlocks = $ipBlocks;
  }
  
  public function getIpBlocks()
  {
    return $this->ipBlocks;
  }
}


class_alias(VmwareStaticIpConfig::class, 'Google_Service_GKEOnPrem_VmwareStaticIpConfig');
