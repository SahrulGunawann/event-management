<?php


namespace Google\Service\Dataflow;

class InstructionInput extends \Google\Model
{
  
  public $outputNum;
  
  public $producerInstructionIndex;

  
  public function setOutputNum($outputNum)
  {
    $this->outputNum = $outputNum;
  }
  
  public function getOutputNum()
  {
    return $this->outputNum;
  }
  
  public function setProducerInstructionIndex($producerInstructionIndex)
  {
    $this->producerInstructionIndex = $producerInstructionIndex;
  }
  
  public function getProducerInstructionIndex()
  {
    return $this->producerInstructionIndex;
  }
}


class_alias(InstructionInput::class, 'Google_Service_Dataflow_InstructionInput');
