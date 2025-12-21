<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2AddLocalInventoriesRequest extends \Google\Collection
{
  protected $collection_key = 'localInventories';
  
  public $addMask;
  
  public $addTime;
  
  public $allowMissing;
  protected $localInventoriesType = GoogleCloudRetailV2LocalInventory::class;
  protected $localInventoriesDataType = 'array';

  
  public function setAddMask($addMask)
  {
    $this->addMask = $addMask;
  }
  
  public function getAddMask()
  {
    return $this->addMask;
  }
  
  public function setAddTime($addTime)
  {
    $this->addTime = $addTime;
  }
  
  public function getAddTime()
  {
    return $this->addTime;
  }
  
  public function setAllowMissing($allowMissing)
  {
    $this->allowMissing = $allowMissing;
  }
  
  public function getAllowMissing()
  {
    return $this->allowMissing;
  }
  
  public function setLocalInventories($localInventories)
  {
    $this->localInventories = $localInventories;
  }
  
  public function getLocalInventories()
  {
    return $this->localInventories;
  }
}


class_alias(GoogleCloudRetailV2AddLocalInventoriesRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2AddLocalInventoriesRequest');
