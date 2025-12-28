<?php


namespace Google\Service\DriveActivity;

class SettingsChange extends \Google\Collection
{
  protected $collection_key = 'restrictionChanges';
  protected $restrictionChangesType = RestrictionChange::class;
  protected $restrictionChangesDataType = 'array';

  
  public function setRestrictionChanges($restrictionChanges)
  {
    $this->restrictionChanges = $restrictionChanges;
  }
  
  public function getRestrictionChanges()
  {
    return $this->restrictionChanges;
  }
}


class_alias(SettingsChange::class, 'Google_Service_DriveActivity_SettingsChange');
