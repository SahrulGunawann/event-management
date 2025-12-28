<?php


namespace Google\Service\Analytics;

class UserDeletionRequestId extends \Google\Model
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


class_alias(UserDeletionRequestId::class, 'Google_Service_Analytics_UserDeletionRequestId');
