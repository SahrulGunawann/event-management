<?php


namespace Google\Service\ToolResults;

class ToolExecutionStep extends \Google\Model
{
  protected $toolExecutionType = ToolExecution::class;
  protected $toolExecutionDataType = '';

  
  public function setToolExecution(ToolExecution $toolExecution)
  {
    $this->toolExecution = $toolExecution;
  }
  
  public function getToolExecution()
  {
    return $this->toolExecution;
  }
}


class_alias(ToolExecutionStep::class, 'Google_Service_ToolResults_ToolExecutionStep');
