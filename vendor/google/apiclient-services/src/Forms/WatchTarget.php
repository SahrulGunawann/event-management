<?php


namespace Google\Service\Forms;

class WatchTarget extends \Google\Model
{
  protected $topicType = CloudPubsubTopic::class;
  protected $topicDataType = '';

  
  public function setTopic(CloudPubsubTopic $topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
}


class_alias(WatchTarget::class, 'Google_Service_Forms_WatchTarget');
