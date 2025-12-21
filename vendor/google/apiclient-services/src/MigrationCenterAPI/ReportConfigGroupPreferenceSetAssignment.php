<?php


namespace Google\Service\MigrationCenterAPI;

class ReportConfigGroupPreferenceSetAssignment extends \Google\Model
{
  
  public $group;
  
  public $preferenceSet;

  
  public function setGroup($group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
  
  public function setPreferenceSet($preferenceSet)
  {
    $this->preferenceSet = $preferenceSet;
  }
  
  public function getPreferenceSet()
  {
    return $this->preferenceSet;
  }
}


class_alias(ReportConfigGroupPreferenceSetAssignment::class, 'Google_Service_MigrationCenterAPI_ReportConfigGroupPreferenceSetAssignment');
