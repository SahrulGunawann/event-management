<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1UpdateChannelPartnerLinkRequest extends \Google\Model
{
  protected $channelPartnerLinkType = GoogleCloudChannelV1ChannelPartnerLink::class;
  protected $channelPartnerLinkDataType = '';
  
  public $updateMask;

  
  public function setChannelPartnerLink(GoogleCloudChannelV1ChannelPartnerLink $channelPartnerLink)
  {
    $this->channelPartnerLink = $channelPartnerLink;
  }
  
  public function getChannelPartnerLink()
  {
    return $this->channelPartnerLink;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GoogleCloudChannelV1UpdateChannelPartnerLinkRequest::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1UpdateChannelPartnerLinkRequest');
