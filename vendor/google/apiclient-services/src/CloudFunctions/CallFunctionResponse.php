<?php


namespace Google\Service\CloudFunctions;

class CallFunctionResponse extends \Google\Model
{
  
  public $error;
  
  public $executionId;
  
  public $result;

  
  public function setError($error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setExecutionId($executionId)
  {
    $this->executionId = $executionId;
  }
  
  public function getExecutionId()
  {
    return $this->executionId;
  }
  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(CallFunctionResponse::class, 'Google_Service_CloudFunctions_CallFunctionResponse');
