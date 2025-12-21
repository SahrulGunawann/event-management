<?php


namespace Google\Service\Safebrowsing;

class UserInfo extends \Google\Model
{
  
  public $regionCode;
  
  public $userId;

  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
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


class_alias(UserInfo::class, 'Google_Service_Safebrowsing_UserInfo');
