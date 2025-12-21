<?php


namespace Google\Service\Adsense;

class ContentAdsSettings extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_DISPLAY = 'DISPLAY';
  
  public const TYPE_FEED = 'FEED';
  
  public const TYPE_ARTICLE = 'ARTICLE';
  
  public const TYPE_MATCHED_CONTENT = 'MATCHED_CONTENT';
  
  public const TYPE_LINK = 'LINK';
  
  public $size;
  
  public $type;

  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ContentAdsSettings::class, 'Google_Service_Adsense_ContentAdsSettings');
