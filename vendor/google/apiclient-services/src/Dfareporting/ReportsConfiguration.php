<?php


namespace Google\Service\Dfareporting;

class ReportsConfiguration extends \Google\Model
{
  
  public $exposureToConversionEnabled;
  protected $lookbackConfigurationType = LookbackConfiguration::class;
  protected $lookbackConfigurationDataType = '';
  
  public $reportGenerationTimeZoneId;

  
  public function setExposureToConversionEnabled($exposureToConversionEnabled)
  {
    $this->exposureToConversionEnabled = $exposureToConversionEnabled;
  }
  
  public function getExposureToConversionEnabled()
  {
    return $this->exposureToConversionEnabled;
  }
  
  public function setLookbackConfiguration(LookbackConfiguration $lookbackConfiguration)
  {
    $this->lookbackConfiguration = $lookbackConfiguration;
  }
  
  public function getLookbackConfiguration()
  {
    return $this->lookbackConfiguration;
  }
  
  public function setReportGenerationTimeZoneId($reportGenerationTimeZoneId)
  {
    $this->reportGenerationTimeZoneId = $reportGenerationTimeZoneId;
  }
  
  public function getReportGenerationTimeZoneId()
  {
    return $this->reportGenerationTimeZoneId;
  }
}


class_alias(ReportsConfiguration::class, 'Google_Service_Dfareporting_ReportsConfiguration');
