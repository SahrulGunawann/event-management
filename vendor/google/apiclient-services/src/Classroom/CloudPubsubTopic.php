<?php


namespace Google\Service\Classroom;

class CloudPubsubTopic extends \Google\Model
{
  
  public $topicName;

  
  public function setTopicName($topicName)
  {
    $this->topicName = $topicName;
  }
  
  public function getTopicName()
  {
    return $this->topicName;
  }
}


class_alias(CloudPubsubTopic::class, 'Google_Service_Classroom_CloudPubsubTopic');
