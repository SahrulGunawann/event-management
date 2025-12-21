<?php


namespace Google\Service\DriveActivity;

class Suggestion extends \Google\Model
{
  
  public const SUBTYPE_SUBTYPE_UNSPECIFIED = 'SUBTYPE_UNSPECIFIED';
  
  public const SUBTYPE_ADDED = 'ADDED';
  
  public const SUBTYPE_DELETED = 'DELETED';
  
  public const SUBTYPE_REPLY_ADDED = 'REPLY_ADDED';
  
  public const SUBTYPE_REPLY_DELETED = 'REPLY_DELETED';
  
  public const SUBTYPE_ACCEPTED = 'ACCEPTED';
  
  public const SUBTYPE_REJECTED = 'REJECTED';
  
  public const SUBTYPE_ACCEPT_DELETED = 'ACCEPT_DELETED';
  
  public const SUBTYPE_REJECT_DELETED = 'REJECT_DELETED';
  
  public $subtype;

  
  public function setSubtype($subtype)
  {
    $this->subtype = $subtype;
  }
  
  public function getSubtype()
  {
    return $this->subtype;
  }
}


class_alias(Suggestion::class, 'Google_Service_DriveActivity_Suggestion');
