<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaUserInfo extends \Google\Model
{
  
  public $timeZone;
  
  public $userAgent;
  
  public $userId;

  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setUserAgent($userAgent)
  {
    $this->userAgent = $userAgent;
  }
  
  public function getUserAgent()
  {
    return $this->userAgent;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaUserInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaUserInfo');
