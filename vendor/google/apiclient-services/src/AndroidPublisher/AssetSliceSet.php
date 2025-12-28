<?php


namespace Google\Service\AndroidPublisher;

class AssetSliceSet extends \Google\Collection
{
  protected $collection_key = 'apkDescription';
  protected $apkDescriptionType = ApkDescription::class;
  protected $apkDescriptionDataType = 'array';
  protected $assetModuleMetadataType = AssetModuleMetadata::class;
  protected $assetModuleMetadataDataType = '';

  
  public function setApkDescription($apkDescription)
  {
    $this->apkDescription = $apkDescription;
  }
  
  public function getApkDescription()
  {
    return $this->apkDescription;
  }
  
  public function setAssetModuleMetadata(AssetModuleMetadata $assetModuleMetadata)
  {
    $this->assetModuleMetadata = $assetModuleMetadata;
  }
  
  public function getAssetModuleMetadata()
  {
    return $this->assetModuleMetadata;
  }
}


class_alias(AssetSliceSet::class, 'Google_Service_AndroidPublisher_AssetSliceSet');
