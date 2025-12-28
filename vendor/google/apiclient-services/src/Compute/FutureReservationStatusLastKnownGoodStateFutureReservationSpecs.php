<?php


namespace Google\Service\Compute;

class FutureReservationStatusLastKnownGoodStateFutureReservationSpecs extends \Google\Model
{
  protected $shareSettingsType = ShareSettings::class;
  protected $shareSettingsDataType = '';
  protected $specificSkuPropertiesType = FutureReservationSpecificSKUProperties::class;
  protected $specificSkuPropertiesDataType = '';
  protected $timeWindowType = FutureReservationTimeWindow::class;
  protected $timeWindowDataType = '';

  
  public function setShareSettings(ShareSettings $shareSettings)
  {
    $this->shareSettings = $shareSettings;
  }
  
  public function getShareSettings()
  {
    return $this->shareSettings;
  }
  
  public function setSpecificSkuProperties(FutureReservationSpecificSKUProperties $specificSkuProperties)
  {
    $this->specificSkuProperties = $specificSkuProperties;
  }
  
  public function getSpecificSkuProperties()
  {
    return $this->specificSkuProperties;
  }
  
  public function setTimeWindow(FutureReservationTimeWindow $timeWindow)
  {
    $this->timeWindow = $timeWindow;
  }
  
  public function getTimeWindow()
  {
    return $this->timeWindow;
  }
}


class_alias(FutureReservationStatusLastKnownGoodStateFutureReservationSpecs::class, 'Google_Service_Compute_FutureReservationStatusLastKnownGoodStateFutureReservationSpecs');
