<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2AddFulfillmentPlacesRequest extends \Google\Collection
{
  protected $collection_key = 'placeIds';
  
  public $addTime;
  
  public $allowMissing;
  
  public $placeIds;
  
  public $type;

  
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
  
  public function setPlaceIds($placeIds)
  {
    $this->placeIds = $placeIds;
  }
  
  public function getPlaceIds()
  {
    return $this->placeIds;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudRetailV2AddFulfillmentPlacesRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2AddFulfillmentPlacesRequest');
