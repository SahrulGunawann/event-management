<?php


namespace Google\Service\ShoppingContent;

class ConversionSource extends \Google\Model
{
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_ARCHIVED = 'ARCHIVED';
  
  public const STATE_PENDING = 'PENDING';
  
  public $conversionSourceId;
  
  public $expireTime;
  protected $googleAnalyticsLinkType = GoogleAnalyticsLink::class;
  protected $googleAnalyticsLinkDataType = '';
  protected $merchantCenterDestinationType = MerchantCenterDestination::class;
  protected $merchantCenterDestinationDataType = '';
  
  public $state;

  
  public function setConversionSourceId($conversionSourceId)
  {
    $this->conversionSourceId = $conversionSourceId;
  }
  
  public function getConversionSourceId()
  {
    return $this->conversionSourceId;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setGoogleAnalyticsLink(GoogleAnalyticsLink $googleAnalyticsLink)
  {
    $this->googleAnalyticsLink = $googleAnalyticsLink;
  }
  
  public function getGoogleAnalyticsLink()
  {
    return $this->googleAnalyticsLink;
  }
  
  public function setMerchantCenterDestination(MerchantCenterDestination $merchantCenterDestination)
  {
    $this->merchantCenterDestination = $merchantCenterDestination;
  }
  
  public function getMerchantCenterDestination()
  {
    return $this->merchantCenterDestination;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(ConversionSource::class, 'Google_Service_ShoppingContent_ConversionSource');
