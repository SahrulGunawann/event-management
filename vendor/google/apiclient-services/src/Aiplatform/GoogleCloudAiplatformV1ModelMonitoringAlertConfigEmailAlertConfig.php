<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelMonitoringAlertConfigEmailAlertConfig extends \Google\Collection
{
  protected $collection_key = 'userEmails';
  
  public $userEmails;

  
  public function setUserEmails($userEmails)
  {
    $this->userEmails = $userEmails;
  }
  
  public function getUserEmails()
  {
    return $this->userEmails;
  }
}


class_alias(GoogleCloudAiplatformV1ModelMonitoringAlertConfigEmailAlertConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelMonitoringAlertConfigEmailAlertConfig');
