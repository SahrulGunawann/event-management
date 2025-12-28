<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ProvisionCloudIdentityRequest extends \Google\Model
{
  protected $cloudIdentityInfoType = GoogleCloudChannelV1CloudIdentityInfo::class;
  protected $cloudIdentityInfoDataType = '';
  protected $userType = GoogleCloudChannelV1AdminUser::class;
  protected $userDataType = '';
  
  public $validateOnly;

  
  public function setCloudIdentityInfo(GoogleCloudChannelV1CloudIdentityInfo $cloudIdentityInfo)
  {
    $this->cloudIdentityInfo = $cloudIdentityInfo;
  }
  
  public function getCloudIdentityInfo()
  {
    return $this->cloudIdentityInfo;
  }
  
  public function setUser(GoogleCloudChannelV1AdminUser $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(GoogleCloudChannelV1ProvisionCloudIdentityRequest::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ProvisionCloudIdentityRequest');
