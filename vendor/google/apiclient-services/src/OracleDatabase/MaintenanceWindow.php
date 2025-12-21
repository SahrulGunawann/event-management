<?php


namespace Google\Service\OracleDatabase;

class MaintenanceWindow extends \Google\Collection
{
  
  public const PATCHING_MODE_PATCHING_MODE_UNSPECIFIED = 'PATCHING_MODE_UNSPECIFIED';
  
  public const PATCHING_MODE_ROLLING = 'ROLLING';
  
  public const PATCHING_MODE_NON_ROLLING = 'NON_ROLLING';
  
  public const PREFERENCE_MAINTENANCE_WINDOW_PREFERENCE_UNSPECIFIED = 'MAINTENANCE_WINDOW_PREFERENCE_UNSPECIFIED';
  
  public const PREFERENCE_CUSTOM_PREFERENCE = 'CUSTOM_PREFERENCE';
  
  public const PREFERENCE_NO_PREFERENCE = 'NO_PREFERENCE';
  protected $collection_key = 'weeksOfMonth';
  
  public $customActionTimeoutMins;
  
  public $daysOfWeek;
  
  public $hoursOfDay;
  
  public $isCustomActionTimeoutEnabled;
  
  public $leadTimeWeek;
  
  public $months;
  
  public $patchingMode;
  
  public $preference;
  
  public $weeksOfMonth;

  
  public function setCustomActionTimeoutMins($customActionTimeoutMins)
  {
    $this->customActionTimeoutMins = $customActionTimeoutMins;
  }
  
  public function getCustomActionTimeoutMins()
  {
    return $this->customActionTimeoutMins;
  }
  
  public function setDaysOfWeek($daysOfWeek)
  {
    $this->daysOfWeek = $daysOfWeek;
  }
  
  public function getDaysOfWeek()
  {
    return $this->daysOfWeek;
  }
  
  public function setHoursOfDay($hoursOfDay)
  {
    $this->hoursOfDay = $hoursOfDay;
  }
  
  public function getHoursOfDay()
  {
    return $this->hoursOfDay;
  }
  
  public function setIsCustomActionTimeoutEnabled($isCustomActionTimeoutEnabled)
  {
    $this->isCustomActionTimeoutEnabled = $isCustomActionTimeoutEnabled;
  }
  
  public function getIsCustomActionTimeoutEnabled()
  {
    return $this->isCustomActionTimeoutEnabled;
  }
  
  public function setLeadTimeWeek($leadTimeWeek)
  {
    $this->leadTimeWeek = $leadTimeWeek;
  }
  
  public function getLeadTimeWeek()
  {
    return $this->leadTimeWeek;
  }
  
  public function setMonths($months)
  {
    $this->months = $months;
  }
  
  public function getMonths()
  {
    return $this->months;
  }
  
  public function setPatchingMode($patchingMode)
  {
    $this->patchingMode = $patchingMode;
  }
  
  public function getPatchingMode()
  {
    return $this->patchingMode;
  }
  
  public function setPreference($preference)
  {
    $this->preference = $preference;
  }
  
  public function getPreference()
  {
    return $this->preference;
  }
  
  public function setWeeksOfMonth($weeksOfMonth)
  {
    $this->weeksOfMonth = $weeksOfMonth;
  }
  
  public function getWeeksOfMonth()
  {
    return $this->weeksOfMonth;
  }
}


class_alias(MaintenanceWindow::class, 'Google_Service_OracleDatabase_MaintenanceWindow');
