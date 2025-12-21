<?php


namespace Google\Service\DriveActivity;

class DataLeakPreventionChange extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_FLAGGED = 'FLAGGED';
  
  public const TYPE_CLEARED = 'CLEARED';
  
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


class_alias(DataLeakPreventionChange::class, 'Google_Service_DriveActivity_DataLeakPreventionChange');
