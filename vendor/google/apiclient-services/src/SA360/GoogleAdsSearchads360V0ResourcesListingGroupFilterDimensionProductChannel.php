<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductChannel extends \Google\Model
{
  
  public const CHANNEL_UNSPECIFIED = 'UNSPECIFIED';
  
  public const CHANNEL_UNKNOWN = 'UNKNOWN';
  
  public const CHANNEL_ONLINE = 'ONLINE';
  
  public const CHANNEL_LOCAL = 'LOCAL';
  
  public $channel;

  
  public function setChannel($channel)
  {
    $this->channel = $channel;
  }
  
  public function getChannel()
  {
    return $this->channel;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductChannel::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductChannel');
