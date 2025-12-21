<?php


namespace Google\Service\Ideahub;

class GoogleSearchIdeahubV1betaIdea extends \Google\Collection
{
  protected $collection_key = 'topics';
  
  public $name;
  
  public $text;
  protected $topicsType = GoogleSearchIdeahubV1betaTopic::class;
  protected $topicsDataType = 'array';
  public $topics;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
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


class_alias(GoogleSearchIdeahubV1betaIdea::class, 'Google_Service_Ideahub_GoogleSearchIdeahubV1betaIdea');
