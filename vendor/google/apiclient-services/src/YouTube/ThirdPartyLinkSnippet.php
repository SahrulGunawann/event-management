<?php


namespace Google\Service\YouTube;

class ThirdPartyLinkSnippet extends \Google\Model
{
  public const TYPE_linkUnspecified = 'linkUnspecified';
  
  public const TYPE_channelToStoreLink = 'channelToStoreLink';
  protected $channelToStoreLinkType = ChannelToStoreLinkDetails::class;
  protected $channelToStoreLinkDataType = '';
  
  public $type;

  
  public function setChannelToStoreLink(ChannelToStoreLinkDetails $channelToStoreLink)
  {
    $this->channelToStoreLink = $channelToStoreLink;
  }
  
  public function getChannelToStoreLink()
  {
    return $this->channelToStoreLink;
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


class_alias(ThirdPartyLinkSnippet::class, 'Google_Service_YouTube_ThirdPartyLinkSnippet');
