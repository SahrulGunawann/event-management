<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesCampaignAssetSet extends \Google\Model
{
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_REMOVED = 'REMOVED';
  
  public $assetSet;
  
  public $campaign;
  
  public $resourceName;
  
  public $status;

  
  public function setAssetSet($assetSet)
  {
    $this->assetSet = $assetSet;
  }
  
  public function getAssetSet()
  {
    return $this->assetSet;
  }
  
  public function setCampaign($campaign)
  {
    $this->campaign = $campaign;
  }
  
  public function getCampaign()
  {
    return $this->campaign;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesCampaignAssetSet::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesCampaignAssetSet');
