<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1beta1ReplayConfig extends \Google\Model
{
  
  public $logSource;
  protected $policyOverlayType = GoogleIamV1Policy::class;
  protected $policyOverlayDataType = 'map';

  
  public function setLogSource($logSource)
  {
    $this->logSource = $logSource;
  }
  
  public function getLogSource()
  {
    return $this->logSource;
  }
  
  public function setPolicyOverlay($policyOverlay)
  {
    $this->policyOverlay = $policyOverlay;
  }
  
  public function getPolicyOverlay()
  {
    return $this->policyOverlay;
  }
}


class_alias(GoogleCloudPolicysimulatorV1beta1ReplayConfig::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1beta1ReplayConfig');
