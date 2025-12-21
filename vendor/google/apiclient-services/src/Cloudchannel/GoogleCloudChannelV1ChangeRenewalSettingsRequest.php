<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ChangeRenewalSettingsRequest extends \Google\Model
{
  protected $renewalSettingsType = GoogleCloudChannelV1RenewalSettings::class;
  protected $renewalSettingsDataType = '';
  
  public $requestId;

  
  public function setRenewalSettings(GoogleCloudChannelV1RenewalSettings $renewalSettings)
  {
    $this->renewalSettings = $renewalSettings;
  }
  
  public function getRenewalSettings()
  {
    return $this->renewalSettings;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(GoogleCloudChannelV1ChangeRenewalSettingsRequest::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ChangeRenewalSettingsRequest');
