<?php


namespace Google\Service\Classroom;

class ListTopicResponse extends \Google\Collection
{
  protected $collection_key = 'topic';
  
  public $nextPageToken;
  protected $topicType = Topic::class;
  protected $topicDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTopic($topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
}


class_alias(ListTopicResponse::class, 'Google_Service_Classroom_ListTopicResponse');
