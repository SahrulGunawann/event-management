<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1ReplayConfig extends \Google\Model
{
  
  public const LOG_SOURCE_LOG_SOURCE_UNSPECIFIED = 'LOG_SOURCE_UNSPECIFIED';
  
  public const LOG_SOURCE_RECENT_ACCESSES = 'RECENT_ACCESSES';
  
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


class_alias(GoogleCloudPolicysimulatorV1ReplayConfig::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1ReplayConfig');
