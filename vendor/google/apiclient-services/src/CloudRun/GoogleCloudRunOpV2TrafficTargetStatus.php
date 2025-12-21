<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2TrafficTargetStatus extends \Google\Model
{
  
  public $percent;
  
  public $revision;
  
  public $tag;
  
  public $type;
  
  public $uri;

  
  public function setPercent($percent)
  {
    $this->percent = $percent;
  }
  
  public function getPercent()
  {
    return $this->percent;
  }
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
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


class_alias(GoogleCloudRunOpV2TrafficTargetStatus::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2TrafficTargetStatus');
