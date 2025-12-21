<?php


namespace Google\Service\Ideahub;

class GoogleSearchIdeahubV1betaIdeaActivity extends \Google\Collection
{
  protected $collection_key = 'topics';
  
  public $ideas;
  
  public $name;
  
  public $topics;
  
  public $type;
  
  public $uri;

  
  public function setIdeas($ideas)
  {
    $this->ideas = $ideas;
  }
  
  public function getIdeas()
  {
    return $this->ideas;
  }
  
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
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleSearchIdeahubV1betaIdeaActivity::class, 'Google_Service_Ideahub_GoogleSearchIdeahubV1betaIdeaActivity');
