<?php


namespace Google\Service\AnalyticsReporting;

class User extends \Google\Model
{
  
  public $type;
  
  public $userId;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(User::class, 'Google_Service_AnalyticsReporting_User');
