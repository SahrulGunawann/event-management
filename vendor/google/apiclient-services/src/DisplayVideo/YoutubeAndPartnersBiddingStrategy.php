<?php


namespace Google\Service\DisplayVideo;

class YoutubeAndPartnersBiddingStrategy extends \Google\Model
{
  
  public const AD_GROUP_EFFECTIVE_TARGET_CPA_SOURCE_BIDDING_SOURCE_UNSPECIFIED = 'BIDDING_SOURCE_UNSPECIFIED';
  
  public const AD_GROUP_EFFECTIVE_TARGET_CPA_SOURCE_BIDDING_SOURCE_LINE_ITEM = 'BIDDING_SOURCE_LINE_ITEM';
  
  public const AD_GROUP_EFFECTIVE_TARGET_CPA_SOURCE_BIDDING_SOURCE_AD_GROUP = 'BIDDING_SOURCE_AD_GROUP';
  
  public const TYPE_YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_UNSPECIFIED = 'YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_UNSPECIFIED';
  
  public const TYPE_YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_MANUAL_CPV = 'YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_MANUAL_CPV';
  
  public const TYPE_YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_MANUAL_CPM = 'YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_MANUAL_CPM';
  
  public const TYPE_YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_TARGET_CPA = 'YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_TARGET_CPA';
  
  public const TYPE_YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_TARGET_CPM = 'YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_TARGET_CPM';
  
  public const TYPE_YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_RESERVE_CPM = 'YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_RESERVE_CPM';
  
  public const TYPE_YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_MAXIMIZE_LIFT = 'YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_MAXIMIZE_LIFT';
  
  public const TYPE_YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_MAXIMIZE_CONVERSIONS = 'YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_MAXIMIZE_CONVERSIONS';
  
  public const TYPE_YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_TARGET_CPV = 'YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_TARGET_CPV';
  
  public const TYPE_YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_TARGET_ROAS = 'YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_TARGET_ROAS';
  
  public const TYPE_YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_MAXIMIZE_CONVERSION_VALUE = 'YOUTUBE_AND_PARTNERS_BIDDING_STRATEGY_TYPE_MAXIMIZE_CONVERSION_VALUE';
  
  public $adGroupEffectiveTargetCpaSource;
  
  public $adGroupEffectiveTargetCpaValue;
  
  public $type;
  
  public $value;

  
  public function setAdGroupEffectiveTargetCpaSource($adGroupEffectiveTargetCpaSource)
  {
    $this->adGroupEffectiveTargetCpaSource = $adGroupEffectiveTargetCpaSource;
  }
  
  public function getAdGroupEffectiveTargetCpaSource()
  {
    return $this->adGroupEffectiveTargetCpaSource;
  }
  
  public function setAdGroupEffectiveTargetCpaValue($adGroupEffectiveTargetCpaValue)
  {
    $this->adGroupEffectiveTargetCpaValue = $adGroupEffectiveTargetCpaValue;
  }
  
  public function getAdGroupEffectiveTargetCpaValue()
  {
    return $this->adGroupEffectiveTargetCpaValue;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(YoutubeAndPartnersBiddingStrategy::class, 'Google_Service_DisplayVideo_YoutubeAndPartnersBiddingStrategy');
