<?php


namespace Google\Service\Testing;

class DeviceIpBlockCatalog extends \Google\Collection
{
  protected $collection_key = 'ipBlocks';
  protected $ipBlocksType = DeviceIpBlock::class;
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


class_alias(DeviceIpBlockCatalog::class, 'Google_Service_Testing_DeviceIpBlockCatalog');
