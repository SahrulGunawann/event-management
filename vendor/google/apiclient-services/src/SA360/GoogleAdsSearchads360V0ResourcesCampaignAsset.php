<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesCampaignAsset extends \Google\Model
{
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_REMOVED = 'REMOVED';
  
  public const STATUS_PAUSED = 'PAUSED';
  
  public $asset;
  
  public $campaign;
  
  public $resourceName;
  
  public $status;

  
  public function setAsset($asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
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


class_alias(GoogleAdsSearchads360V0ResourcesCampaignAsset::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesCampaignAsset');
