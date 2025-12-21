<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1PublishAction extends \Google\Collection
{
  protected $collection_key = 'messages';
  
  public $messages;
  
  public $topicId;

  
  public function setMessages($messages)
  {
    $this->messages = $messages;
  }
  
  public function getMessages()
  {
    return $this->messages;
  }
  
  public function setTopicId($topicId)
  {
    $this->topicId = $topicId;
  }
  
  public function getTopicId()
  {
    return $this->topicId;
  }
}


class_alias(GoogleCloudContentwarehouseV1PublishAction::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1PublishAction');
