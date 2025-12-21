<?php


namespace Google\Service\Dataflow;

class ReadInstruction extends \Google\Model
{
  protected $sourceType = Source::class;
  protected $sourceDataType = '';

  
  public function setSource(Source $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(ReadInstruction::class, 'Google_Service_Dataflow_ReadInstruction');
