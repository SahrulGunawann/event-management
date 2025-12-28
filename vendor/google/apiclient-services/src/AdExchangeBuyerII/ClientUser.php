<?php


namespace Google\Service\AdExchangeBuyerII;

class ClientUser extends \Google\Model
{
  
  public const STATUS_USER_STATUS_UNSPECIFIED = 'USER_STATUS_UNSPECIFIED';
  
  public const STATUS_PENDING = 'PENDING';
  
  public const STATUS_ACTIVE = 'ACTIVE';
  
  public const STATUS_DISABLED = 'DISABLED';
  
  public $clientAccountId;
  
  public $email;
  
  public $status;
  
  public $userId;

  
  public function setClientAccountId($clientAccountId)
  {
    $this->clientAccountId = $clientAccountId;
  }
  
  public function getClientAccountId()
  {
    return $this->clientAccountId;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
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


class_alias(ClientUser::class, 'Google_Service_AdExchangeBuyerII_ClientUser');
