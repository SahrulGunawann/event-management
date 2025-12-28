<?php


namespace Google\Service\Script;

class ExecutionResponse extends \Google\Model
{
  
  public $result;

  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(ExecutionResponse::class, 'Google_Service_Script_ExecutionResponse');
