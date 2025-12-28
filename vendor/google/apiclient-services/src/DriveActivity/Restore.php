<?php


namespace Google\Service\DriveActivity;

class Restore extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_UNTRASH = 'UNTRASH';
  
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


class_alias(Restore::class, 'Google_Service_DriveActivity_Restore');
