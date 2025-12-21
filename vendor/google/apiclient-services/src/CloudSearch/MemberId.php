<?php


namespace Google\Service\CloudSearch;

class MemberId extends \Google\Model
{
  protected $rosterIdType = RosterId::class;
  protected $rosterIdDataType = '';
  protected $userIdType = UserId::class;
  protected $userIdDataType = '';

  
  public function setRosterId(RosterId $rosterId)
  {
    $this->rosterId = $rosterId;
  }
  
  public function getRosterId()
  {
    return $this->rosterId;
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


class_alias(MemberId::class, 'Google_Service_CloudSearch_MemberId');
