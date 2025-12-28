<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteMemberId extends \Google\Model
{
  protected $rosterIdType = AppsDynamiteRosterId::class;
  protected $rosterIdDataType = '';
  protected $userIdType = AppsDynamiteUserId::class;
  protected $userIdDataType = '';

  
  public function setRosterId(AppsDynamiteRosterId $rosterId)
  {
    $this->rosterId = $rosterId;
  }
  
  public function getRosterId()
  {
    return $this->rosterId;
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


class_alias(AppsDynamiteMemberId::class, 'Google_Service_CloudSearch_AppsDynamiteMemberId');
