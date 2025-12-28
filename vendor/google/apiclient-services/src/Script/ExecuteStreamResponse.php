<?php


namespace Google\Service\Script;

class ExecuteStreamResponse extends \Google\Model
{
  protected $resultType = ScriptExecutionResult::class;
  protected $resultDataType = '';

  
  public function setResult(ScriptExecutionResult $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(ExecuteStreamResponse::class, 'Google_Service_Script_ExecuteStreamResponse');
