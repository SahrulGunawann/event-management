<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2FulfillmentInfo extends \Google\Collection
{
  protected $collection_key = 'placeIds';
  
  public $placeIds;
  
  public $type;

  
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


class_alias(GoogleCloudRetailV2FulfillmentInfo::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2FulfillmentInfo');
