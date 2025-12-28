<?php


namespace Google\Service\Dataflow;

class Sink extends \Google\Model
{
  
  public $codec;
  
  public $spec;

  
  public function setCodec($codec)
  {
    $this->codec = $codec;
  }
  
  public function getCodec()
  {
    return $this->codec;
  }
  
  public function setSpec($spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
}


class_alias(Sink::class, 'Google_Service_Dataflow_Sink');
