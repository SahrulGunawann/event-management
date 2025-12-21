<?php


namespace Google\Service\Dataflow;

class PartialGroupByKeyInstruction extends \Google\Collection
{
  protected $collection_key = 'sideInputs';
  protected $inputType = InstructionInput::class;
  protected $inputDataType = '';
  
  public $inputElementCodec;
  
  public $originalCombineValuesInputStoreName;
  
  public $originalCombineValuesStepName;
  protected $sideInputsType = SideInputInfo::class;
  protected $sideInputsDataType = 'array';
  
  public $valueCombiningFn;

  
  public function setInput(InstructionInput $input)
  {
    $this->input = $input;
  }
  
  public function getInput()
  {
    return $this->input;
  }
  
  public function setInputElementCodec($inputElementCodec)
  {
    $this->inputElementCodec = $inputElementCodec;
  }
  
  public function getInputElementCodec()
  {
    return $this->inputElementCodec;
  }
  
  public function setOriginalCombineValuesInputStoreName($originalCombineValuesInputStoreName)
  {
    $this->originalCombineValuesInputStoreName = $originalCombineValuesInputStoreName;
  }
  
  public function getOriginalCombineValuesInputStoreName()
  {
    return $this->originalCombineValuesInputStoreName;
  }
  
  public function setOriginalCombineValuesStepName($originalCombineValuesStepName)
  {
    $this->originalCombineValuesStepName = $originalCombineValuesStepName;
  }
  
  public function getOriginalCombineValuesStepName()
  {
    return $this->originalCombineValuesStepName;
  }
  
  public function setSideInputs($sideInputs)
  {
    $this->sideInputs = $sideInputs;
  }
  
  public function getSideInputs()
  {
    return $this->sideInputs;
  }
  
  public function setValueCombiningFn($valueCombiningFn)
  {
    $this->valueCombiningFn = $valueCombiningFn;
  }
  
  public function getValueCombiningFn()
  {
    return $this->valueCombiningFn;
  }
}


class_alias(PartialGroupByKeyInstruction::class, 'Google_Service_Dataflow_PartialGroupByKeyInstruction');
