<?php


namespace Google\Service\CloudSearch;

class UserMentionData extends \Google\Model
{
  
  public $email;
  protected $userType = PrincipalProto::class;
  protected $userDataType = '';
  
  public $userGaiaId;
  
  public $userId;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setUser(PrincipalProto $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
  
  public function setUserGaiaId($userGaiaId)
  {
    $this->userGaiaId = $userGaiaId;
  }
  
  public function getUserGaiaId()
  {
    return $this->userGaiaId;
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


class_alias(UserMentionData::class, 'Google_Service_CloudSearch_UserMentionData');
