<?php


namespace Google\Service\CloudSearch;

class DriveFollowUpRestrict extends \Google\Model
{
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  public const TYPE_FOLLOWUP_SUGGESTIONS = 'FOLLOWUP_SUGGESTIONS';
  public const TYPE_FOLLOWUP_ACTION_ITEMS = 'FOLLOWUP_ACTION_ITEMS';
  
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


class_alias(DriveFollowUpRestrict::class, 'Google_Service_CloudSearch_DriveFollowUpRestrict');
