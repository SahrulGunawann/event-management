<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2TrafficTarget extends \Google\Model
{
  
  public $percent;
  
  public $revision;
  
  public $tag;
  
  public $type;

  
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
}


class_alias(GoogleCloudRunOpV2TrafficTarget::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2TrafficTarget');
