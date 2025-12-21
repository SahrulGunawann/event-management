<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteInviteeInfo extends \Google\Model
{
  
  public $email;
  protected $userIdType = AppsDynamiteUserId::class;
  protected $userIdDataType = '';

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setUserId(AppsDynamiteUserId $userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(AppsDynamiteInviteeInfo::class, 'Google_Service_CloudSearch_AppsDynamiteInviteeInfo');
