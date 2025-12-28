<?php


namespace Google\Service\CloudSearch;

class DriveLocationRestrict extends \Google\Model
{
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  public const TYPE_TRASHED = 'TRASHED';
  public const TYPE_STARRED = 'STARRED';
  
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


class_alias(DriveLocationRestrict::class, 'Google_Service_CloudSearch_DriveLocationRestrict');
