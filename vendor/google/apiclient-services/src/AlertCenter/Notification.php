<?php


namespace Google\Service\AlertCenter;

class Notification extends \Google\Model
{
  protected $cloudPubsubTopicType = CloudPubsubTopic::class;
  protected $cloudPubsubTopicDataType = '';

  
  public function setCloudPubsubTopic(CloudPubsubTopic $cloudPubsubTopic)
  {
    $this->cloudPubsubTopic = $cloudPubsubTopic;
  }
  
  public function getCloudPubsubTopic()
  {
    return $this->cloudPubsubTopic;
  }
}


class_alias(Notification::class, 'Google_Service_AlertCenter_Notification');
