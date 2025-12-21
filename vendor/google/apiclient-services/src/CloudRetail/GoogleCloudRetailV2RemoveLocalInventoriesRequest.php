<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2RemoveLocalInventoriesRequest extends \Google\Collection
{
  protected $collection_key = 'placeIds';
  
  public $allowMissing;
  
  public $placeIds;
  
  public $removeTime;

  
  public function setAllowMissing($allowMissing)
  {
    $this->allowMissing = $allowMissing;
  }
  
  public function getAllowMissing()
  {
    return $this->allowMissing;
  }
  
  public function setPlaceIds($placeIds)
  {
    $this->placeIds = $placeIds;
  }
  
  public function getPlaceIds()
  {
    return $this->placeIds;
  }
  
  public function setRemoveTime($removeTime)
  {
    $this->removeTime = $removeTime;
  }
  
  public function getRemoveTime()
  {
    return $this->removeTime;
  }
}


class_alias(GoogleCloudRetailV2RemoveLocalInventoriesRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2RemoveLocalInventoriesRequest');
