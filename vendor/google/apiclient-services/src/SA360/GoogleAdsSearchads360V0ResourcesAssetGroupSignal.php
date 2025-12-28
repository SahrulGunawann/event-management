<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAssetGroupSignal extends \Google\Model
{
  
  public $assetGroup;
  protected $audienceType = GoogleAdsSearchads360V0CommonAudienceInfo::class;
  protected $audienceDataType = '';
  
  public $resourceName;

  
  public function setAssetGroup($assetGroup)
  {
    $this->assetGroup = $assetGroup;
  }
  
  public function getAssetGroup()
  {
    return $this->assetGroup;
  }
  
  public function setAudience(GoogleAdsSearchads360V0CommonAudienceInfo $audience)
  {
    $this->audience = $audience;
  }
  
  public function getAudience()
  {
    return $this->audience;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesAssetGroupSignal::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAssetGroupSignal');
