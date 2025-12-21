<?php


namespace Google\Service\CloudSearch;

class InviteeInfo extends \Google\Model
{
  
  public $email;
  protected $userIdType = UserId::class;
  protected $userIdDataType = '';

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setUserId(UserId $userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(InviteeInfo::class, 'Google_Service_CloudSearch_InviteeInfo');
