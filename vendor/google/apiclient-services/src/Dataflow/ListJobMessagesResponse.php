<?php


namespace Google\Service\Dataflow;

class ListJobMessagesResponse extends \Google\Collection
{
  protected $collection_key = 'jobMessages';
  protected $autoscalingEventsType = AutoscalingEvent::class;
  protected $autoscalingEventsDataType = 'array';
  protected $jobMessagesType = JobMessage::class;
  protected $jobMessagesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAutoscalingEvents($autoscalingEvents)
  {
    $this->autoscalingEvents = $autoscalingEvents;
  }
  
  public function getAutoscalingEvents()
  {
    return $this->autoscalingEvents;
  }
  
  public function setJobMessages($jobMessages)
  {
    $this->jobMessages = $jobMessages;
  }
  
  public function getJobMessages()
  {
    return $this->jobMessages;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListJobMessagesResponse::class, 'Google_Service_Dataflow_ListJobMessagesResponse');
