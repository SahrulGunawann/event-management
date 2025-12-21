<?php


namespace Google\Service\Dataflow;

class ParDoInstruction extends \Google\Collection
{
  protected $collection_key = 'sideInputs';
  protected $inputType = InstructionInput::class;
  protected $inputDataType = '';
  protected $multiOutputInfosType = MultiOutputInfo::class;
  protected $multiOutputInfosDataType = 'array';
  
  public $numOutputs;
  protected $sideInputsType = SideInputInfo::class;
  protected $sideInputsDataType = 'array';
  
  public $userFn;

  
  public function setInput(InstructionInput $input)
  {
    $this->input = $input;
  }
  
  public function getInput()
  {
    return $this->input;
  }
  
  public function setMultiOutputInfos($multiOutputInfos)
  {
    $this->multiOutputInfos = $multiOutputInfos;
  }
  
  public function getMultiOutputInfos()
  {
    return $this->multiOutputInfos;
  }
  
  public function setNumOutputs($numOutputs)
  {
    $this->numOutputs = $numOutputs;
  }
  
  public function getNumOutputs()
  {
    return $this->numOutputs;
  }
  
  public function setSideInputs($sideInputs)
  {
    $this->sideInputs = $sideInputs;
  }
  
  public function getSideInputs()
  {
    return $this->sideInputs;
  }
  
  public function setUserFn($userFn)
  {
    $this->userFn = $userFn;
  }
  
  public function getUserFn()
  {
    return $this->userFn;
  }
}


class_alias(ParDoInstruction::class, 'Google_Service_Dataflow_ParDoInstruction');
