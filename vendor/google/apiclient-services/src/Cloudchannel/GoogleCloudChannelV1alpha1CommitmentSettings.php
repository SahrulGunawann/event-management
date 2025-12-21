<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1CommitmentSettings extends \Google\Model
{
  
  public $endTime;
  protected $renewalSettingsType = GoogleCloudChannelV1alpha1RenewalSettings::class;
  protected $renewalSettingsDataType = '';
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setRenewalSettings(GoogleCloudChannelV1alpha1RenewalSettings $renewalSettings)
  {
    $this->renewalSettings = $renewalSettings;
  }
  
  public function getRenewalSettings()
  {
    return $this->renewalSettings;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GoogleCloudChannelV1alpha1CommitmentSettings::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1CommitmentSettings');
