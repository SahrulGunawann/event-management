<?php


namespace Google\Service\Dataflow;

class StreamingSideInputLocation extends \Google\Model
{
  
  public $stateFamily;
  
  public $tag;

  
  public function setStateFamily($stateFamily)
  {
    $this->stateFamily = $stateFamily;
  }
  
  public function getStateFamily()
  {
    return $this->stateFamily;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(StreamingSideInputLocation::class, 'Google_Service_Dataflow_StreamingSideInputLocation');
