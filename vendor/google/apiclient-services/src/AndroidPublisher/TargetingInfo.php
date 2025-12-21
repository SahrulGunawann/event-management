<?php


namespace Google\Service\AndroidPublisher;

class TargetingInfo extends \Google\Collection
{
  protected $collection_key = 'variant';
  protected $assetSliceSetType = AssetSliceSet::class;
  protected $assetSliceSetDataType = 'array';
  
  public $packageName;
  protected $variantType = SplitApkVariant::class;
  protected $variantDataType = 'array';

  
  public function setAssetSliceSet($assetSliceSet)
  {
    $this->assetSliceSet = $assetSliceSet;
  }
  
  public function getAssetSliceSet()
  {
    return $this->assetSliceSet;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setVariant($variant)
  {
    $this->variant = $variant;
  }
  
  public function getVariant()
  {
    return $this->variant;
  }
}


class_alias(TargetingInfo::class, 'Google_Service_AndroidPublisher_TargetingInfo');
