<?php


namespace Google\Service\DisplayVideo;

class YoutubeAssetAssociationLocationAssetFilterLocationMatchingFunction extends \Google\Collection
{
  protected $collection_key = 'locationAssetIds';
  
  public $business;
  
  public $labels;
  
  public $locationAssetIds;

  
  public function setBusiness($business)
  {
    $this->business = $business;
  }
  
  public function getBusiness()
  {
    return $this->business;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLocationAssetIds($locationAssetIds)
  {
    $this->locationAssetIds = $locationAssetIds;
  }
  
  public function getLocationAssetIds()
  {
    return $this->locationAssetIds;
  }
}


class_alias(YoutubeAssetAssociationLocationAssetFilterLocationMatchingFunction::class, 'Google_Service_DisplayVideo_YoutubeAssetAssociationLocationAssetFilterLocationMatchingFunction');
