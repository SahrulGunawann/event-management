<?php


namespace Google\Service\CloudTalentSolution;

class MendelDebugInput extends \Google\Model
{
  protected $namespacedDebugInputType = NamespacedDebugInput::class;
  protected $namespacedDebugInputDataType = 'map';

  
  public function setNamespacedDebugInput($namespacedDebugInput)
  {
    $this->namespacedDebugInput = $namespacedDebugInput;
  }
  
  public function getNamespacedDebugInput()
  {
    return $this->namespacedDebugInput;
  }
}


class_alias(MendelDebugInput::class, 'Google_Service_CloudTalentSolution_MendelDebugInput');
