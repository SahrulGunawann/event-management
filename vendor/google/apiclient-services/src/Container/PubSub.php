<?php


namespace Google\Service\Container;

class PubSub extends \Google\Model
{
  
  public $enabled;
  protected $filterType = Filter::class;
  protected $filterDataType = '';
  
  public $topic;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setFilter(Filter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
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


class_alias(PubSub::class, 'Google_Service_Container_PubSub');
