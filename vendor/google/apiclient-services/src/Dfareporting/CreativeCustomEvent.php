<?php


namespace Google\Service\Dfareporting;

class CreativeCustomEvent extends \Google\Model
{
  public const ADVERTISER_CUSTOM_EVENT_TYPE_ADVERTISER_EVENT_TIMER = 'ADVERTISER_EVENT_TIMER';
  public const ADVERTISER_CUSTOM_EVENT_TYPE_ADVERTISER_EVENT_EXIT = 'ADVERTISER_EVENT_EXIT';
  public const ADVERTISER_CUSTOM_EVENT_TYPE_ADVERTISER_EVENT_COUNTER = 'ADVERTISER_EVENT_COUNTER';
  
  public const ARTWORK_TYPE_ARTWORK_TYPE_FLASH = 'ARTWORK_TYPE_FLASH';
  
  public const ARTWORK_TYPE_ARTWORK_TYPE_HTML5 = 'ARTWORK_TYPE_HTML5';
  
  public const ARTWORK_TYPE_ARTWORK_TYPE_MIXED = 'ARTWORK_TYPE_MIXED';
  
  public const ARTWORK_TYPE_ARTWORK_TYPE_IMAGE = 'ARTWORK_TYPE_IMAGE';
  
  public const TARGET_TYPE_TARGET_BLANK = 'TARGET_BLANK';
  
  public const TARGET_TYPE_TARGET_TOP = 'TARGET_TOP';
  
  public const TARGET_TYPE_TARGET_SELF = 'TARGET_SELF';
  
  public const TARGET_TYPE_TARGET_PARENT = 'TARGET_PARENT';
  
  public const TARGET_TYPE_TARGET_POPUP = 'TARGET_POPUP';
  
  public $advertiserCustomEventId;
  
  public $advertiserCustomEventName;
  
  public $advertiserCustomEventType;
  
  public $artworkLabel;
  
  public $artworkType;
  protected $exitClickThroughUrlType = CreativeClickThroughUrl::class;
  protected $exitClickThroughUrlDataType = '';
  
  public $id;
  protected $popupWindowPropertiesType = PopupWindowProperties::class;
  protected $popupWindowPropertiesDataType = '';
  
  public $targetType;
  
  public $videoReportingId;

  
  public function setAdvertiserCustomEventId($advertiserCustomEventId)
  {
    $this->advertiserCustomEventId = $advertiserCustomEventId;
  }
  
  public function getAdvertiserCustomEventId()
  {
    return $this->advertiserCustomEventId;
  }
  
  public function setAdvertiserCustomEventName($advertiserCustomEventName)
  {
    $this->advertiserCustomEventName = $advertiserCustomEventName;
  }
  
  public function getAdvertiserCustomEventName()
  {
    return $this->advertiserCustomEventName;
  }
  
  public function setAdvertiserCustomEventType($advertiserCustomEventType)
  {
    $this->advertiserCustomEventType = $advertiserCustomEventType;
  }
  
  public function getAdvertiserCustomEventType()
  {
    return $this->advertiserCustomEventType;
  }
  
  public function setArtworkLabel($artworkLabel)
  {
    $this->artworkLabel = $artworkLabel;
  }
  
  public function getArtworkLabel()
  {
    return $this->artworkLabel;
  }
  
  public function setArtworkType($artworkType)
  {
    $this->artworkType = $artworkType;
  }
  
  public function getArtworkType()
  {
    return $this->artworkType;
  }
  
  public function setExitClickThroughUrl(CreativeClickThroughUrl $exitClickThroughUrl)
  {
    $this->exitClickThroughUrl = $exitClickThroughUrl;
  }
  
  public function getExitClickThroughUrl()
  {
    return $this->exitClickThroughUrl;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setPopupWindowProperties(PopupWindowProperties $popupWindowProperties)
  {
    $this->popupWindowProperties = $popupWindowProperties;
  }
  
  public function getPopupWindowProperties()
  {
    return $this->popupWindowProperties;
  }
  
  public function setTargetType($targetType)
  {
    $this->targetType = $targetType;
  }
  
  public function getTargetType()
  {
    return $this->targetType;
  }
  
  public function setVideoReportingId($videoReportingId)
  {
    $this->videoReportingId = $videoReportingId;
  }
  
  public function getVideoReportingId()
  {
    return $this->videoReportingId;
  }
}


class_alias(CreativeCustomEvent::class, 'Google_Service_Dfareporting_CreativeCustomEvent');
