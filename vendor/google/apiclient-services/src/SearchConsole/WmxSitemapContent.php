<?php


namespace Google\Service\SearchConsole;

class WmxSitemapContent extends \Google\Model
{
  public const TYPE_WEB = 'WEB';
  public const TYPE_IMAGE = 'IMAGE';
  public const TYPE_VIDEO = 'VIDEO';
  public const TYPE_NEWS = 'NEWS';
  public const TYPE_MOBILE = 'MOBILE';
  public const TYPE_ANDROID_APP = 'ANDROID_APP';
  
  public const TYPE_PATTERN = 'PATTERN';
  public const TYPE_IOS_APP = 'IOS_APP';
  
  public const TYPE_DATA_FEED_ELEMENT = 'DATA_FEED_ELEMENT';
  
  public $indexed;
  
  public $submitted;
  
  public $type;

  
  public function setIndexed($indexed)
  {
    $this->indexed = $indexed;
  }
  
  public function getIndexed()
  {
    return $this->indexed;
  }
  
  public function setSubmitted($submitted)
  {
    $this->submitted = $submitted;
  }
  
  public function getSubmitted()
  {
    return $this->submitted;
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


class_alias(WmxSitemapContent::class, 'Google_Service_SearchConsole_WmxSitemapContent');
