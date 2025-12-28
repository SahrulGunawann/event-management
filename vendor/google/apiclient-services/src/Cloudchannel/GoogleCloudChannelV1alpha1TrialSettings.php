<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1TrialSettings extends \Google\Model
{
  
  public $endTime;
  
  public $trial;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setTrial($trial)
  {
    $this->trial = $trial;
  }
  
  public function getTrial()
  {
    return $this->trial;
  }
}


class_alias(GoogleCloudChannelV1alpha1TrialSettings::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1TrialSettings');
