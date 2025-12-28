<?php


namespace Google\Service\ManagedKafka;

class ConsumerGroup extends \Google\Model
{
  
  public $name;
  protected $topicsType = ConsumerTopicMetadata::class;
  protected $topicsDataType = 'map';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTopics($topics)
  {
    $this->topics = $topics;
  }
  
  public function getTopics()
  {
    return $this->topics;
  }
}


class_alias(ConsumerGroup::class, 'Google_Service_ManagedKafka_ConsumerGroup');
