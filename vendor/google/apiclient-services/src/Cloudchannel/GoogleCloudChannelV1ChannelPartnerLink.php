<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ChannelPartnerLink extends \Google\Model
{
  
  public const LINK_STATE_CHANNEL_PARTNER_LINK_STATE_UNSPECIFIED = 'CHANNEL_PARTNER_LINK_STATE_UNSPECIFIED';
  
  public const LINK_STATE_INVITED = 'INVITED';
  
  public const LINK_STATE_ACTIVE = 'ACTIVE';
  
  public const LINK_STATE_REVOKED = 'REVOKED';
  
  public const LINK_STATE_SUSPENDED = 'SUSPENDED';
  protected $channelPartnerCloudIdentityInfoType = GoogleCloudChannelV1CloudIdentityInfo::class;
  protected $channelPartnerCloudIdentityInfoDataType = '';
  
  public $createTime;
  
  public $inviteLinkUri;
  
  public $linkState;
  
  public $name;
  
  public $publicId;
  
  public $resellerCloudIdentityId;
  
  public $updateTime;

  
  public function setChannelPartnerCloudIdentityInfo(GoogleCloudChannelV1CloudIdentityInfo $channelPartnerCloudIdentityInfo)
  {
    $this->channelPartnerCloudIdentityInfo = $channelPartnerCloudIdentityInfo;
  }
  
  public function getChannelPartnerCloudIdentityInfo()
  {
    return $this->channelPartnerCloudIdentityInfo;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setInviteLinkUri($inviteLinkUri)
  {
    $this->inviteLinkUri = $inviteLinkUri;
  }
  
  public function getInviteLinkUri()
  {
    return $this->inviteLinkUri;
  }
  
  public function setLinkState($linkState)
  {
    $this->linkState = $linkState;
  }
  
  public function getLinkState()
  {
    return $this->linkState;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPublicId($publicId)
  {
    $this->publicId = $publicId;
  }
  
  public function getPublicId()
  {
    return $this->publicId;
  }
  
  public function setResellerCloudIdentityId($resellerCloudIdentityId)
  {
    $this->resellerCloudIdentityId = $resellerCloudIdentityId;
  }
  
  public function getResellerCloudIdentityId()
  {
    return $this->resellerCloudIdentityId;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudChannelV1ChannelPartnerLink::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ChannelPartnerLink');
