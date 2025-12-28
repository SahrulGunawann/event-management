<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2DynamicMuteRecord extends \Google\Model
{
  
  public $matchTime;
  
  public $muteConfig;

  
  public function setMatchTime($matchTime)
  {
    $this->matchTime = $matchTime;
  }
  
  public function getMatchTime()
  {
    return $this->matchTime;
  }
  
  public function setMuteConfig($muteConfig)
  {
    $this->muteConfig = $muteConfig;
  }
  
  public function getMuteConfig()
  {
    return $this->muteConfig;
  }
}


class_alias(GoogleCloudSecuritycenterV2DynamicMuteRecord::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2DynamicMuteRecord');
