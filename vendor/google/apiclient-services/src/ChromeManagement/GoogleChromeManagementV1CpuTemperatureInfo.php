<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CpuTemperatureInfo extends \Google\Model
{
  
  public $label;
  
  public $temperatureCelsius;

  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setTemperatureCelsius($temperatureCelsius)
  {
    $this->temperatureCelsius = $temperatureCelsius;
  }
  
  public function getTemperatureCelsius()
  {
    return $this->temperatureCelsius;
  }
}


class_alias(GoogleChromeManagementV1CpuTemperatureInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CpuTemperatureInfo');
