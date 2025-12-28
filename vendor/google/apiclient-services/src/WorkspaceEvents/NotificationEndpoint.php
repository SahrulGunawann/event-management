<?php


namespace Google\Service\WorkspaceEvents;

class NotificationEndpoint extends \Google\Model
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


class_alias(NotificationEndpoint::class, 'Google_Service_WorkspaceEvents_NotificationEndpoint');
