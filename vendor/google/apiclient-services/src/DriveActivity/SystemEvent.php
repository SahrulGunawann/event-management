<?php


namespace Google\Service\DriveActivity;

class SystemEvent extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_USER_DELETION = 'USER_DELETION';
  
  public const TYPE_TRASH_AUTO_PURGE = 'TRASH_AUTO_PURGE';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(SystemEvent::class, 'Google_Service_DriveActivity_SystemEvent');
