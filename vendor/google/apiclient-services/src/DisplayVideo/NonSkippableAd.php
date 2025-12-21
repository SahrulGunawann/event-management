<?php


namespace Google\Service\DisplayVideo;

class NonSkippableAd extends \Google\Model
{
  protected $commonInStreamAttributeType = CommonInStreamAttribute::class;
  protected $commonInStreamAttributeDataType = '';
  
  public $customParameters;

  
  public function setCommonInStreamAttribute(CommonInStreamAttribute $commonInStreamAttribute)
  {
    $this->commonInStreamAttribute = $commonInStreamAttribute;
  }
  
  public function getCommonInStreamAttribute()
  {
    return $this->commonInStreamAttribute;
  }
  
  public function setCustomParameters($customParameters)
  {
    $this->customParameters = $customParameters;
  }
  
  public function getCustomParameters()
  {
    return $this->customParameters;
  }
}


class_alias(NonSkippableAd::class, 'Google_Service_DisplayVideo_NonSkippableAd');
