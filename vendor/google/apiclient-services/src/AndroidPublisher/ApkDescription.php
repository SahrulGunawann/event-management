<?php


namespace Google\Service\AndroidPublisher;

class ApkDescription extends \Google\Model
{
  protected $assetSliceMetadataType = SplitApkMetadata::class;
  protected $assetSliceMetadataDataType = '';
  protected $instantApkMetadataType = SplitApkMetadata::class;
  protected $instantApkMetadataDataType = '';
  
  public $path;
  protected $splitApkMetadataType = SplitApkMetadata::class;
  protected $splitApkMetadataDataType = '';
  protected $standaloneApkMetadataType = StandaloneApkMetadata::class;
  protected $standaloneApkMetadataDataType = '';
  protected $targetingType = ApkTargeting::class;
  protected $targetingDataType = '';

  
  public function setAssetSliceMetadata(SplitApkMetadata $assetSliceMetadata)
  {
    $this->assetSliceMetadata = $assetSliceMetadata;
  }
  
  public function getAssetSliceMetadata()
  {
    return $this->assetSliceMetadata;
  }
  
  public function setInstantApkMetadata(SplitApkMetadata $instantApkMetadata)
  {
    $this->instantApkMetadata = $instantApkMetadata;
  }
  
  public function getInstantApkMetadata()
  {
    return $this->instantApkMetadata;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setSplitApkMetadata(SplitApkMetadata $splitApkMetadata)
  {
    $this->splitApkMetadata = $splitApkMetadata;
  }
  
  public function getSplitApkMetadata()
  {
    return $this->splitApkMetadata;
  }
  
  public function setStandaloneApkMetadata(StandaloneApkMetadata $standaloneApkMetadata)
  {
    $this->standaloneApkMetadata = $standaloneApkMetadata;
  }
  
  public function getStandaloneApkMetadata()
  {
    return $this->standaloneApkMetadata;
  }
  
  public function setTargeting(ApkTargeting $targeting)
  {
    $this->targeting = $targeting;
  }
  
  public function getTargeting()
  {
    return $this->targeting;
  }
}


class_alias(ApkDescription::class, 'Google_Service_AndroidPublisher_ApkDescription');
