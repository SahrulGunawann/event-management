<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonAssetInteractionTarget extends \Google\Model
{
  
  public $asset;
  
  public $interactionOnThisAsset;

  
  public function setAsset($asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
  }
  
  public function setInteractionOnThisAsset($interactionOnThisAsset)
  {
    $this->interactionOnThisAsset = $interactionOnThisAsset;
  }
  
  public function getInteractionOnThisAsset()
  {
    return $this->interactionOnThisAsset;
  }
}


class_alias(GoogleAdsSearchads360V0CommonAssetInteractionTarget::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonAssetInteractionTarget');
