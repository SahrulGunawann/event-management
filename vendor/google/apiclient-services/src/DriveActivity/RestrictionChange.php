<?php


namespace Google\Service\DriveActivity;

class RestrictionChange extends \Google\Model
{
  
  public const FEATURE_FEATURE_UNSPECIFIED = 'FEATURE_UNSPECIFIED';
  
  public const FEATURE_SHARING_OUTSIDE_DOMAIN = 'SHARING_OUTSIDE_DOMAIN';
  
  public const FEATURE_DIRECT_SHARING = 'DIRECT_SHARING';
  
  public const FEATURE_ITEM_DUPLICATION = 'ITEM_DUPLICATION';
  
  public const FEATURE_DRIVE_FILE_STREAM = 'DRIVE_FILE_STREAM';
  
  public const FEATURE_FILE_ORGANIZER_CAN_SHARE_FOLDERS = 'FILE_ORGANIZER_CAN_SHARE_FOLDERS';
  
  public const FEATURE_READERS_CAN_DOWNLOAD = 'READERS_CAN_DOWNLOAD';
  
  public const FEATURE_WRITERS_CAN_DOWNLOAD = 'WRITERS_CAN_DOWNLOAD';
  
  public const NEW_RESTRICTION_RESTRICTION_UNSPECIFIED = 'RESTRICTION_UNSPECIFIED';
  
  public const NEW_RESTRICTION_UNRESTRICTED = 'UNRESTRICTED';
  
  public const NEW_RESTRICTION_FULLY_RESTRICTED = 'FULLY_RESTRICTED';
  
  public $feature;
  
  public $newRestriction;

  
  public function setFeature($feature)
  {
    $this->feature = $feature;
  }
  
  public function getFeature()
  {
    return $this->feature;
  }
  
  public function setNewRestriction($newRestriction)
  {
    $this->newRestriction = $newRestriction;
  }
  
  public function getNewRestriction()
  {
    return $this->newRestriction;
  }
}


class_alias(RestrictionChange::class, 'Google_Service_DriveActivity_RestrictionChange');
