<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAttributionSettings extends \Google\Model
{
  
  public $acquisitionConversionEventLookbackWindow;
  
  public $name;
  
  public $otherConversionEventLookbackWindow;
  
  public $reportingAttributionModel;

  
  public function setAcquisitionConversionEventLookbackWindow($acquisitionConversionEventLookbackWindow)
  {
    $this->acquisitionConversionEventLookbackWindow = $acquisitionConversionEventLookbackWindow;
  }
  
  public function getAcquisitionConversionEventLookbackWindow()
  {
    return $this->acquisitionConversionEventLookbackWindow;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOtherConversionEventLookbackWindow($otherConversionEventLookbackWindow)
  {
    $this->otherConversionEventLookbackWindow = $otherConversionEventLookbackWindow;
  }
  
  public function getOtherConversionEventLookbackWindow()
  {
    return $this->otherConversionEventLookbackWindow;
  }
  
  public function setReportingAttributionModel($reportingAttributionModel)
  {
    $this->reportingAttributionModel = $reportingAttributionModel;
  }
  
  public function getReportingAttributionModel()
  {
    return $this->reportingAttributionModel;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaAttributionSettings::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAttributionSettings');
