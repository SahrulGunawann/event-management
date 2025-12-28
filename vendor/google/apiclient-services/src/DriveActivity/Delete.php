<?php


namespace Google\Service\DriveActivity;

class Delete extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_TRASH = 'TRASH';
  
  public const TYPE_PERMANENT_DELETE = 'PERMANENT_DELETE';
  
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


class_alias(Delete::class, 'Google_Service_DriveActivity_Delete');
