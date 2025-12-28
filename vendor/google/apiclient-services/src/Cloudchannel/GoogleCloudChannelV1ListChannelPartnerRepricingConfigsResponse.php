<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListChannelPartnerRepricingConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'channelPartnerRepricingConfigs';
  protected $channelPartnerRepricingConfigsType = GoogleCloudChannelV1ChannelPartnerRepricingConfig::class;
  protected $channelPartnerRepricingConfigsDataType = 'array';
  
  public $nextPageToken;

  
  public function setChannelPartnerRepricingConfigs($channelPartnerRepricingConfigs)
  {
    $this->channelPartnerRepricingConfigs = $channelPartnerRepricingConfigs;
  }
  
  public function getChannelPartnerRepricingConfigs()
  {
    return $this->channelPartnerRepricingConfigs;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudChannelV1ListChannelPartnerRepricingConfigsResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListChannelPartnerRepricingConfigsResponse');
