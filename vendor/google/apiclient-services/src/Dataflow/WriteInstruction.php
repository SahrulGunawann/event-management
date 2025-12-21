<?php


namespace Google\Service\Dataflow;

class WriteInstruction extends \Google\Model
{
  protected $inputType = InstructionInput::class;
  protected $inputDataType = '';
  protected $sinkType = Sink::class;
  protected $sinkDataType = '';

  
  public function setInput(InstructionInput $input)
  {
    $this->input = $input;
  }
  
  public function getInput()
  {
    return $this->input;
  }
  
  public function setSink(Sink $sink)
  {
    $this->sink = $sink;
  }
  
  public function getSink()
  {
    return $this->sink;
  }
}


class_alias(WriteInstruction::class, 'Google_Service_Dataflow_WriteInstruction');
