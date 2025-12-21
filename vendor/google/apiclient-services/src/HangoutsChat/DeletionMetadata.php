<?php


namespace Google\Service\HangoutsChat;

class DeletionMetadata extends \Google\Model
{
  
  public const DELETION_TYPE_DELETION_TYPE_UNSPECIFIED = 'DELETION_TYPE_UNSPECIFIED';
  
  public const DELETION_TYPE_CREATOR = 'CREATOR';
  
  public const DELETION_TYPE_SPACE_OWNER = 'SPACE_OWNER';
  
  public const DELETION_TYPE_ADMIN = 'ADMIN';
  
  public const DELETION_TYPE_APP_MESSAGE_EXPIRY = 'APP_MESSAGE_EXPIRY';
  
  public const DELETION_TYPE_CREATOR_VIA_APP = 'CREATOR_VIA_APP';
  
  public const DELETION_TYPE_SPACE_OWNER_VIA_APP = 'SPACE_OWNER_VIA_APP';
  
  public const DELETION_TYPE_SPACE_MEMBER = 'SPACE_MEMBER';
  
  public $deletionType;

  
  public function setDeletionType($deletionType)
  {
    $this->deletionType = $deletionType;
  }
  
  public function getDeletionType()
  {
    return $this->deletionType;
  }
}


class_alias(DeletionMetadata::class, 'Google_Service_HangoutsChat_DeletionMetadata');
