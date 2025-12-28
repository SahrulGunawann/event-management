<?php


namespace Google\Service\CloudLifeSciences;

class Metadata extends \Google\Collection
{
  protected $collection_key = 'events';
  
  public $createTime;
  
  public $endTime;
  protected $eventsType = Event::class;
  protected $eventsDataType = 'array';
  
  public $labels;
  protected $pipelineType = Pipeline::class;
  protected $pipelineDataType = '';
  
  public $pubSubTopic;
  
  public $startTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setEvents($events)
  {
    $this->events = $events;
  }
  
  public function getEvents()
  {
    return $this->events;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setPipeline(Pipeline $pipeline)
  {
    $this->pipeline = $pipeline;
  }
  
  public function getPipeline()
  {
    return $this->pipeline;
  }
  
  public function setPubSubTopic($pubSubTopic)
  {
    $this->pubSubTopic = $pubSubTopic;
  }
  
  public function getPubSubTopic()
  {
    return $this->pubSubTopic;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(Metadata::class, 'Google_Service_CloudLifeSciences_Metadata');
