<?php


namespace Google\Service\AndroidPublisher;

class RegionalTaxConfig extends \Google\Model
{
  
  public const STREAMING_TAX_TYPE_STREAMING_TAX_TYPE_UNSPECIFIED = 'STREAMING_TAX_TYPE_UNSPECIFIED';
  
  public const STREAMING_TAX_TYPE_STREAMING_TAX_TYPE_TELCO_VIDEO_RENTAL = 'STREAMING_TAX_TYPE_TELCO_VIDEO_RENTAL';
  
  public const STREAMING_TAX_TYPE_STREAMING_TAX_TYPE_TELCO_VIDEO_SALES = 'STREAMING_TAX_TYPE_TELCO_VIDEO_SALES';
  
  public const STREAMING_TAX_TYPE_STREAMING_TAX_TYPE_TELCO_VIDEO_MULTI_CHANNEL = 'STREAMING_TAX_TYPE_TELCO_VIDEO_MULTI_CHANNEL';
  
  public const STREAMING_TAX_TYPE_STREAMING_TAX_TYPE_TELCO_AUDIO_RENTAL = 'STREAMING_TAX_TYPE_TELCO_AUDIO_RENTAL';
  
  public const STREAMING_TAX_TYPE_STREAMING_TAX_TYPE_TELCO_AUDIO_SALES = 'STREAMING_TAX_TYPE_TELCO_AUDIO_SALES';
  
  public const STREAMING_TAX_TYPE_STREAMING_TAX_TYPE_TELCO_AUDIO_MULTI_CHANNEL = 'STREAMING_TAX_TYPE_TELCO_AUDIO_MULTI_CHANNEL';
  public const TAX_TIER_TAX_TIER_UNSPECIFIED = 'TAX_TIER_UNSPECIFIED';
  public const TAX_TIER_TAX_TIER_BOOKS_1 = 'TAX_TIER_BOOKS_1';
  public const TAX_TIER_TAX_TIER_NEWS_1 = 'TAX_TIER_NEWS_1';
  public const TAX_TIER_TAX_TIER_NEWS_2 = 'TAX_TIER_NEWS_2';
  public const TAX_TIER_TAX_TIER_MUSIC_OR_AUDIO_1 = 'TAX_TIER_MUSIC_OR_AUDIO_1';
  public const TAX_TIER_TAX_TIER_LIVE_OR_BROADCAST_1 = 'TAX_TIER_LIVE_OR_BROADCAST_1';
  
  public $eligibleForStreamingServiceTaxRate;
  
  public $regionCode;
  
  public $streamingTaxType;
  
  public $taxTier;

  
  public function setEligibleForStreamingServiceTaxRate($eligibleForStreamingServiceTaxRate)
  {
    $this->eligibleForStreamingServiceTaxRate = $eligibleForStreamingServiceTaxRate;
  }
  
  public function getEligibleForStreamingServiceTaxRate()
  {
    return $this->eligibleForStreamingServiceTaxRate;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setStreamingTaxType($streamingTaxType)
  {
    $this->streamingTaxType = $streamingTaxType;
  }
  
  public function getStreamingTaxType()
  {
    return $this->streamingTaxType;
  }
  
  public function setTaxTier($taxTier)
  {
    $this->taxTier = $taxTier;
  }
  
  public function getTaxTier()
  {
    return $this->taxTier;
  }
}


class_alias(RegionalTaxConfig::class, 'Google_Service_AndroidPublisher_RegionalTaxConfig');
