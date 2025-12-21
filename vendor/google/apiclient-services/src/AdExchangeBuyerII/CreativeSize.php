<?php


namespace Google\Service\AdExchangeBuyerII;

class CreativeSize extends \Google\Collection
{
  
  public const CREATIVE_SIZE_TYPE_CREATIVE_SIZE_TYPE_UNSPECIFIED = 'CREATIVE_SIZE_TYPE_UNSPECIFIED';
  
  public const CREATIVE_SIZE_TYPE_REGULAR = 'REGULAR';
  
  public const CREATIVE_SIZE_TYPE_INTERSTITIAL = 'INTERSTITIAL';
  
  public const CREATIVE_SIZE_TYPE_VIDEO = 'VIDEO';
  
  public const CREATIVE_SIZE_TYPE_NATIVE = 'NATIVE';
  
  public const NATIVE_TEMPLATE_UNKNOWN_NATIVE_TEMPLATE = 'UNKNOWN_NATIVE_TEMPLATE';
  
  public const NATIVE_TEMPLATE_NATIVE_CONTENT_AD = 'NATIVE_CONTENT_AD';
  
  public const NATIVE_TEMPLATE_NATIVE_APP_INSTALL_AD = 'NATIVE_APP_INSTALL_AD';
  
  public const NATIVE_TEMPLATE_NATIVE_VIDEO_CONTENT_AD = 'NATIVE_VIDEO_CONTENT_AD';
  
  public const NATIVE_TEMPLATE_NATIVE_VIDEO_APP_INSTALL_AD = 'NATIVE_VIDEO_APP_INSTALL_AD';
  
  public const SKIPPABLE_AD_TYPE_SKIPPABLE_AD_TYPE_UNSPECIFIED = 'SKIPPABLE_AD_TYPE_UNSPECIFIED';
  
  public const SKIPPABLE_AD_TYPE_GENERIC = 'GENERIC';
  
  public const SKIPPABLE_AD_TYPE_INSTREAM_SELECT = 'INSTREAM_SELECT';
  
  public const SKIPPABLE_AD_TYPE_NOT_SKIPPABLE = 'NOT_SKIPPABLE';
  protected $collection_key = 'companionSizes';
  
  public $allowedFormats;
  protected $companionSizesType = Size::class;
  protected $companionSizesDataType = 'array';
  
  public $creativeSizeType;
  
  public $nativeTemplate;
  protected $sizeType = Size::class;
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
  
  public function setSize(Size $size)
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


class_alias(CreativeSize::class, 'Google_Service_AdExchangeBuyerII_CreativeSize');
