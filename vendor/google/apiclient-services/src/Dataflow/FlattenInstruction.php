<?php


namespace Google\Service\Dataflow;

class FlattenInstruction extends \Google\Collection
{
  protected $collection_key = 'inputs';
  protected $inputsType = InstructionInput::class;
  protected $inputsDataType = 'array';

  
  public function setInputs($inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
}


class_alias(FlattenInstruction::class, 'Google_Service_Dataflow_FlattenInstruction');
