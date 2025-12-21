<?php


namespace Google\Service\DriveActivity;

class Post extends \Google\Model
{
  
  public const SUBTYPE_SUBTYPE_UNSPECIFIED = 'SUBTYPE_UNSPECIFIED';
  
  public const SUBTYPE_ADDED = 'ADDED';
  
  public const SUBTYPE_DELETED = 'DELETED';
  
  public const SUBTYPE_REPLY_ADDED = 'REPLY_ADDED';
  
  public const SUBTYPE_REPLY_DELETED = 'REPLY_DELETED';
  
  public const SUBTYPE_RESOLVED = 'RESOLVED';
  
  public const SUBTYPE_REOPENED = 'REOPENED';
  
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


class_alias(Post::class, 'Google_Service_DriveActivity_Post');
