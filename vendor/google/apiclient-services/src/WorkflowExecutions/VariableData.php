<?php


namespace Google\Service\WorkflowExecutions;

class VariableData extends \Google\Model
{
  
  public $variables;

  
  public function setVariables($variables)
  {
    $this->variables = $variables;
  }
  
  public function getVariables()
  {
    return $this->variables;
  }
}


class_alias(VariableData::class, 'Google_Service_WorkflowExecutions_VariableData');
