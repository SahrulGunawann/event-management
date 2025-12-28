<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonBusinessProfileLocation extends \Google\Collection
{
  protected $collection_key = 'labels';
  
  public $labels;
  
  public $listingId;
  
  public $storeCode;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setListingId($listingId)
  {
    $this->listingId = $listingId;
  }
  
  public function getListingId()
  {
    return $this->listingId;
  }
  
  public function setStoreCode($storeCode)
  {
    $this->storeCode = $storeCode;
  }
  
  public function getStoreCode()
  {
    return $this->storeCode;
  }
}


class_alias(GoogleAdsSearchads360V0CommonBusinessProfileLocation::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonBusinessProfileLocation');
