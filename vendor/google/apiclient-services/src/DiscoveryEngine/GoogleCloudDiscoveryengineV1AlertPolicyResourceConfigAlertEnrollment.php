<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AlertPolicyResourceConfigAlertEnrollment extends \Google\Model
{
  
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


class_alias(GoogleCloudDiscoveryengineV1AlertPolicyResourceConfigAlertEnrollment::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AlertPolicyResourceConfigAlertEnrollment');
