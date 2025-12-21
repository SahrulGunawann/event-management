<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListChannelPartnerLinksResponse extends \Google\Collection
{
  protected $collection_key = 'channelPartnerLinks';
  protected $channelPartnerLinksType = GoogleCloudChannelV1ChannelPartnerLink::class;
  protected $channelPartnerLinksDataType = 'array';
  
  public $nextPageToken;

  
  public function setChannelPartnerLinks($channelPartnerLinks)
  {
    $this->channelPartnerLinks = $channelPartnerLinks;
  }
  
  public function getChannelPartnerLinks()
  {
    return $this->channelPartnerLinks;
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


class_alias(GoogleCloudChannelV1ListChannelPartnerLinksResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListChannelPartnerLinksResponse');
