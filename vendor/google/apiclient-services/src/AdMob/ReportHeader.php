<?php


namespace Google\Service\AdMob;

class ReportHeader extends \Google\Model
{
  protected $dateRangeType = DateRange::class;
  protected $dateRangeDataType = '';
  protected $localizationSettingsType = LocalizationSettings::class;
  protected $localizationSettingsDataType = '';
  
  public $reportingTimeZone;

  
  public function setDateRange(DateRange $dateRange)
  {
    $this->dateRange = $dateRange;
  }
  
  public function getDateRange()
  {
    return $this->dateRange;
  }
  
  public function setLocalizationSettings(LocalizationSettings $localizationSettings)
  {
    $this->localizationSettings = $localizationSettings;
  }
  
  public function getLocalizationSettings()
  {
    return $this->localizationSettings;
  }
  
  public function setReportingTimeZone($reportingTimeZone)
  {
    $this->reportingTimeZone = $reportingTimeZone;
  }
  
  public function getReportingTimeZone()
  {
    return $this->reportingTimeZone;
  }
}


class_alias(ReportHeader::class, 'Google_Service_AdMob_ReportHeader');
