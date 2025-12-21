<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaIntegrationAlertConfigThresholdValue extends \Google\Model
{
  
  public $absolute;
  
  public $percentage;

  
  public function setAbsolute($absolute)
  {
    $this->absolute = $absolute;
  }
  
  public function getAbsolute()
  {
    return $this->absolute;
  }
  
  public function setPercentage($percentage)
  {
    $this->percentage = $percentage;
  }
  
  public function getPercentage()
  {
    return $this->percentage;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaIntegrationAlertConfigThresholdValue::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaIntegrationAlertConfigThresholdValue');
