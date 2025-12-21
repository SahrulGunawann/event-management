<?php


namespace Google\Service\CloudSearch;

class DriveTimeSpanRestrict extends \Google\Model
{
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  public const TYPE_TODAY = 'TODAY';
  public const TYPE_YESTERDAY = 'YESTERDAY';
  public const TYPE_LAST_7_DAYS = 'LAST_7_DAYS';
  
  public const TYPE_LAST_30_DAYS = 'LAST_30_DAYS';
  
  public const TYPE_LAST_90_DAYS = 'LAST_90_DAYS';
  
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


class_alias(DriveTimeSpanRestrict::class, 'Google_Service_CloudSearch_DriveTimeSpanRestrict');
