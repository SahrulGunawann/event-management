<?php


namespace Google\Service\CloudHealthcare;

class NotificationConfig extends \Google\Model
{
  
  public $pubsubTopic;
  
  public $sendForBulkImport;

  
  public function setPubsubTopic($pubsubTopic)
  {
    $this->pubsubTopic = $pubsubTopic;
  }
  
  public function getPubsubTopic()
  {
    return $this->pubsubTopic;
  }
  
  public function setSendForBulkImport($sendForBulkImport)
  {
    $this->sendForBulkImport = $sendForBulkImport;
  }
  
  public function getSendForBulkImport()
  {
    return $this->sendForBulkImport;
  }
}


class_alias(NotificationConfig::class, 'Google_Service_CloudHealthcare_NotificationConfig');
