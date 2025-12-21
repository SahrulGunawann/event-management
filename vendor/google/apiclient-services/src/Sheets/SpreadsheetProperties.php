<?php


namespace Google\Service\Sheets;

class SpreadsheetProperties extends \Google\Model
{
  
  public const AUTO_RECALC_RECALCULATION_INTERVAL_UNSPECIFIED = 'RECALCULATION_INTERVAL_UNSPECIFIED';
  
  public const AUTO_RECALC_ON_CHANGE = 'ON_CHANGE';
  
  public const AUTO_RECALC_MINUTE = 'MINUTE';
  
  public const AUTO_RECALC_HOUR = 'HOUR';
  
  public $autoRecalc;
  protected $defaultFormatType = CellFormat::class;
  protected $defaultFormatDataType = '';
  
  public $importFunctionsExternalUrlAccessAllowed;
  protected $iterativeCalculationSettingsType = IterativeCalculationSettings::class;
  protected $iterativeCalculationSettingsDataType = '';
  
  public $locale;
  protected $spreadsheetThemeType = SpreadsheetTheme::class;
  protected $spreadsheetThemeDataType = '';
  
  public $timeZone;
  
  public $title;

  
  public function setAutoRecalc($autoRecalc)
  {
    $this->autoRecalc = $autoRecalc;
  }
  
  public function getAutoRecalc()
  {
    return $this->autoRecalc;
  }
  
  public function setDefaultFormat(CellFormat $defaultFormat)
  {
    $this->defaultFormat = $defaultFormat;
  }
  
  public function getDefaultFormat()
  {
    return $this->defaultFormat;
  }
  
  public function setImportFunctionsExternalUrlAccessAllowed($importFunctionsExternalUrlAccessAllowed)
  {
    $this->importFunctionsExternalUrlAccessAllowed = $importFunctionsExternalUrlAccessAllowed;
  }
  
  public function getImportFunctionsExternalUrlAccessAllowed()
  {
    return $this->importFunctionsExternalUrlAccessAllowed;
  }
  
  public function setIterativeCalculationSettings(IterativeCalculationSettings $iterativeCalculationSettings)
  {
    $this->iterativeCalculationSettings = $iterativeCalculationSettings;
  }
  
  public function getIterativeCalculationSettings()
  {
    return $this->iterativeCalculationSettings;
  }
  
  public function setLocale($locale)
  {
    $this->locale = $locale;
  }
  
  public function getLocale()
  {
    return $this->locale;
  }
  
  public function setSpreadsheetTheme(SpreadsheetTheme $spreadsheetTheme)
  {
    $this->spreadsheetTheme = $spreadsheetTheme;
  }
  
  public function getSpreadsheetTheme()
  {
    return $this->spreadsheetTheme;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(SpreadsheetProperties::class, 'Google_Service_Sheets_SpreadsheetProperties');
