<?php


namespace Google\Service\AdExchangeBuyer;

class TargetingValueCreativeSize extends \Google\Collection
{
  protected $collection_key = 'companionSizes';
  public $allowedFormats;
  protected $companionSizesType = TargetingValueSize::class;
  protected $companionSizesDataType = 'array';
  public $creativeSizeType;
  public $nativeTemplate;
  protected $sizeType = TargetingValueSize::class;
  protected $sizeDataType = '';
  public $skippableAdType;

  public function setAllowedFormats($allowedFormats)
  {
    $this->allowedFormats = $allowedFormats;
  }
  public function getAllowedFormats()
  {
    return $this->allowedFormats;
  }
  
  public function setCompanionSizes($companionSizes)
  {
    $this->companionSizes = $companionSizes;
  }
  
  public function getCompanionSizes()
  {
    return $this->companionSizes;
  }
  public function setCreativeSizeType($creativeSizeType)
  {
    $this->creativeSizeType = $creativeSizeType;
  }
  public function getCreativeSizeType()
  {
    return $this->creativeSizeType;
  }
  public function setNativeTemplate($nativeTemplate)
  {
    $this->nativeTemplate = $nativeTemplate;
  }
  public function getNativeTemplate()
  {
    return $this->nativeTemplate;
  }
  
  public function setSize(TargetingValueSize $size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  public function setSkippableAdType($skippableAdType)
  {
    $this->skippableAdType = $skippableAdType;
  }
  public function getSkippableAdType()
  {
    return $this->skippableAdType;
  }
}


class_alias(TargetingValueCreativeSize::class, 'Google_Service_AdExchangeBuyer_TargetingValueCreativeSize');
