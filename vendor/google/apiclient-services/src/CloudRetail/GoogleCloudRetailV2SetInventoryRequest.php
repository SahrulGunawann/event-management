<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SetInventoryRequest extends \Google\Model
{
  
  public $allowMissing;
  protected $inventoryType = GoogleCloudRetailV2Product::class;
  protected $inventoryDataType = '';
  
  public $setMask;
  
  public $setTime;

  
  public function setAllowMissing($allowMissing)
  {
    $this->allowMissing = $allowMissing;
  }
  
  public function getAllowMissing()
  {
    return $this->allowMissing;
  }
  
  public function setInventory(GoogleCloudRetailV2Product $inventory)
  {
    $this->inventory = $inventory;
  }
  
  public function getInventory()
  {
    return $this->inventory;
  }
  
  public function setSetMask($setMask)
  {
    $this->setMask = $setMask;
  }
  
  public function getSetMask()
  {
    return $this->setMask;
  }
  
  public function setSetTime($setTime)
  {
    $this->setTime = $setTime;
  }
  
  public function getSetTime()
  {
    return $this->setTime;
  }
}


class_alias(GoogleCloudRetailV2SetInventoryRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SetInventoryRequest');
