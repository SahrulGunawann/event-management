<?php


namespace Google\Service\CloudBillingBudget;

class GoogleCloudBillingBudgetsV1NotificationsRule extends \Google\Collection
{
  protected $collection_key = 'monitoringNotificationChannels';
  
  public $disableDefaultIamRecipients;
  
  public $enableProjectLevelRecipients;
  
  public $monitoringNotificationChannels;
  
  public $pubsubTopic;
  
  public $schemaVersion;

  
  public function setDisableDefaultIamRecipients($disableDefaultIamRecipients)
  {
    $this->disableDefaultIamRecipients = $disableDefaultIamRecipients;
  }
  
  public function getDisableDefaultIamRecipients()
  {
    return $this->disableDefaultIamRecipients;
  }
  
  public function setEnableProjectLevelRecipients($enableProjectLevelRecipients)
  {
    $this->enableProjectLevelRecipients = $enableProjectLevelRecipients;
  }
  
  public function getEnableProjectLevelRecipients()
  {
    return $this->enableProjectLevelRecipients;
  }
  
  public function setMonitoringNotificationChannels($monitoringNotificationChannels)
  {
    $this->monitoringNotificationChannels = $monitoringNotificationChannels;
  }
  
  public function getMonitoringNotificationChannels()
  {
    return $this->monitoringNotificationChannels;
  }
  
  public function setPubsubTopic($pubsubTopic)
  {
    $this->pubsubTopic = $pubsubTopic;
  }
  
  public function getPubsubTopic()
  {
    return $this->pubsubTopic;
  }
  
  public function setSchemaVersion($schemaVersion)
  {
    $this->schemaVersion = $schemaVersion;
  }
  
  public function getSchemaVersion()
  {
    return $this->schemaVersion;
  }
}


class_alias(GoogleCloudBillingBudgetsV1NotificationsRule::class, 'Google_Service_CloudBillingBudget_GoogleCloudBillingBudgetsV1NotificationsRule');
