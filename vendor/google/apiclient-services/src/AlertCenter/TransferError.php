<?php


namespace Google\Service\AlertCenter;

class TransferError extends \Google\Model
{
  
  public const ENTITY_TYPE_TRANSFER_ENTITY_TYPE_UNSPECIFIED = 'TRANSFER_ENTITY_TYPE_UNSPECIFIED';
  
  public const ENTITY_TYPE_TRANSFER_AUTO_ATTENDANT = 'TRANSFER_AUTO_ATTENDANT';
  
  public const ENTITY_TYPE_TRANSFER_RING_GROUP = 'TRANSFER_RING_GROUP';
  
  public const ENTITY_TYPE_TRANSFER_USER = 'TRANSFER_USER';
  
  public const INVALID_REASON_TRANSFER_INVALID_REASON_UNSPECIFIED = 'TRANSFER_INVALID_REASON_UNSPECIFIED';
  
  public const INVALID_REASON_TRANSFER_TARGET_DELETED = 'TRANSFER_TARGET_DELETED';
  
  public const INVALID_REASON_UNLICENSED = 'UNLICENSED';
  
  public const INVALID_REASON_SUSPENDED = 'SUSPENDED';
  
  public const INVALID_REASON_NO_PHONE_NUMBER = 'NO_PHONE_NUMBER';
  
  public $email;
  
  public $entityType;
  
  public $id;
  
  public $invalidReason;
  
  public $name;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setEntityType($entityType)
  {
    $this->entityType = $entityType;
  }
  
  public function getEntityType()
  {
    return $this->entityType;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInvalidReason($invalidReason)
  {
    $this->invalidReason = $invalidReason;
  }
  
  public function getInvalidReason()
  {
    return $this->invalidReason;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(TransferError::class, 'Google_Service_AlertCenter_TransferError');
