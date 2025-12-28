<?php


namespace Google\Service\DisplayVideo;

class BumperAd extends \Google\Model
{
  protected $commonInStreamAttributeType = CommonInStreamAttribute::class;
  protected $commonInStreamAttributeDataType = '';

  
  public function setCommonInStreamAttribute(CommonInStreamAttribute $commonInStreamAttribute)
  {
    $this->commonInStreamAttribute = $commonInStreamAttribute;
  }
  
  public function getCommonInStreamAttribute()
  {
    return $this->commonInStreamAttribute;
  }
}


class_alias(BumperAd::class, 'Google_Service_DisplayVideo_BumperAd');
