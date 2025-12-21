<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAlertPolicyConfigAlertEnrollment extends \Google\Model
{
  
  public const ENROLL_STATE_ENROLL_STATES_UNSPECIFIED = 'ENROLL_STATES_UNSPECIFIED';
  
  public const ENROLL_STATE_ENROLLED = 'ENROLLED';
  
  public const ENROLL_STATE_DECLINED = 'DECLINED';
  
  public $alertId;
  
  public $enrollState;

  
  public function setAlertId($alertId)
  {
    $this->alertId = $alertId;
  }
  
  public function getAlertId()
  {
    return $this->alertId;
  }
  
  public function setEnrollState($enrollState)
  {
    $this->enrollState = $enrollState;
  }
  
  public function getEnrollState()
  {
    return $this->enrollState;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAlertPolicyConfigAlertEnrollment::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAlertPolicyConfigAlertEnrollment');
