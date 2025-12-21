<?php


namespace Google\Service\CloudAsset;

class TemporalAsset extends \Google\Model
{
  
  public const PRIOR_ASSET_STATE_PRIOR_ASSET_STATE_UNSPECIFIED = 'PRIOR_ASSET_STATE_UNSPECIFIED';
  
  public const PRIOR_ASSET_STATE_PRESENT = 'PRESENT';
  
  public const PRIOR_ASSET_STATE_INVALID = 'INVALID';
  
  public const PRIOR_ASSET_STATE_DOES_NOT_EXIST = 'DOES_NOT_EXIST';
  
  public const PRIOR_ASSET_STATE_DELETED = 'DELETED';
  protected $assetType = Asset::class;
  protected $assetDataType = '';
  
  public $deleted;
  protected $priorAssetType = Asset::class;
  protected $priorAssetDataType = '';
  
  public $priorAssetState;
  protected $windowType = TimeWindow::class;
  protected $windowDataType = '';

  
  public function setAsset(Asset $asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
  }
  
  public function setDeleted($deleted)
  {
    $this->deleted = $deleted;
  }
  
  public function getDeleted()
  {
    return $this->deleted;
  }
  
  public function setPriorAsset(Asset $priorAsset)
  {
    $this->priorAsset = $priorAsset;
  }
  
  public function getPriorAsset()
  {
    return $this->priorAsset;
  }
  
  public function setPriorAssetState($priorAssetState)
  {
    $this->priorAssetState = $priorAssetState;
  }
  
  public function getPriorAssetState()
  {
    return $this->priorAssetState;
  }
  
  public function setWindow(TimeWindow $window)
  {
    $this->window = $window;
  }
  
  public function getWindow()
  {
    return $this->window;
  }
}


class_alias(TemporalAsset::class, 'Google_Service_CloudAsset_TemporalAsset');
