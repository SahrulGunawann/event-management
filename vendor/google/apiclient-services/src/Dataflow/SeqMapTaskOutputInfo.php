<?php


namespace Google\Service\Dataflow;

class SeqMapTaskOutputInfo extends \Google\Model
{
  protected $sinkType = Sink::class;
  protected $sinkDataType = '';
  
  public $tag;

  
  public function setSink(Sink $sink)
  {
    $this->sink = $sink;
  }
  
  public function getSink()
  {
    return $this->sink;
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


class_alias(SeqMapTaskOutputInfo::class, 'Google_Service_Dataflow_SeqMapTaskOutputInfo');
