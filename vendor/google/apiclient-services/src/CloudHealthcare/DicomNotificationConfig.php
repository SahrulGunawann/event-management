<?php


namespace Google\Service\CloudHealthcare;

class DicomNotificationConfig extends \Google\Model
{
  
  public $pubsubTopic;

  
  public function setPubsubTopic($pubsubTopic)
  {
    $this->pubsubTopic = $pubsubTopic;
  }
  
  public function getPubsubTopic()
  {
    return $this->pubsubTopic;
  }
}


class_alias(DicomNotificationConfig::class, 'Google_Service_CloudHealthcare_DicomNotificationConfig');
