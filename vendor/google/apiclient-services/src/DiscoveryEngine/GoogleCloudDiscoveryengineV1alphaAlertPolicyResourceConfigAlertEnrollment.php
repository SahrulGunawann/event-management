<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAlertPolicyResourceConfigAlertEnrollment extends \Google\Model
{
  
  public const ENROLL_STATE_ENROLL_STATE_UNSPECIFIED = 'ENROLL_STATE_UNSPECIFIED';
  
  public const ENROLL_STATE_ENROLLED = 'ENROLLED';
  
  public const ENROLL_STATE_DECLINED = 'DECLINED';
  
  public $alertId;
  
  public $enrollState;
  
  public $notificationParams;

  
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
  
  public function setNotificationParams($notificationParams)
  {
    $this->notificationParams = $notificationParams;
  }
  
  public function getNotificationParams()
  {
    return $this->notificationParams;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAlertPolicyResourceConfigAlertEnrollment::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAlertPolicyResourceConfigAlertEnrollment');
