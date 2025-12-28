<?php


namespace Google\Service\SecurityCommandCenter;

class ListAssetsResult extends \Google\Model
{
  
  public const STATE_CHANGE_UNUSED = 'UNUSED';
  
  public const STATE_CHANGE_ADDED = 'ADDED';
  
  public const STATE_CHANGE_REMOVED = 'REMOVED';
  
  public const STATE_CHANGE_ACTIVE = 'ACTIVE';
  protected $assetType = Asset::class;
  protected $assetDataType = '';
  
  public $stateChange;

  
  public function setAsset(Asset $asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
  }
  
  public function setStateChange($stateChange)
  {
    $this->stateChange = $stateChange;
  }
  
  public function getStateChange()
  {
    return $this->stateChange;
  }
}


class_alias(ListAssetsResult::class, 'Google_Service_SecurityCommandCenter_ListAssetsResult');
