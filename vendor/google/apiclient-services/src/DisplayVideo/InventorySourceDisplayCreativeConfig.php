<?php


namespace Google\Service\DisplayVideo;

class InventorySourceDisplayCreativeConfig extends \Google\Model
{
  protected $creativeSizeType = Dimensions::class;
  protected $creativeSizeDataType = '';

  
  public function setCreativeSize(Dimensions $creativeSize)
  {
    $this->creativeSize = $creativeSize;
  }
  
  public function getCreativeSize()
  {
    return $this->creativeSize;
  }
}


class_alias(InventorySourceDisplayCreativeConfig::class, 'Google_Service_DisplayVideo_InventorySourceDisplayCreativeConfig');
