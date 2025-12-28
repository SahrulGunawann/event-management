<?php


namespace Google\Service\AnalyticsHub;

class PubSubTopicSource extends \Google\Collection
{
  protected $collection_key = 'dataAffinityRegions';
  
  public $dataAffinityRegions;
  
  public $topic;

  
  public function setDataAffinityRegions($dataAffinityRegions)
  {
    $this->dataAffinityRegions = $dataAffinityRegions;
  }
  
  public function getDataAffinityRegions()
  {
    return $this->dataAffinityRegions;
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


class_alias(PubSubTopicSource::class, 'Google_Service_AnalyticsHub_PubSubTopicSource');
