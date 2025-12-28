<?php


namespace Google\Service\FirebaseDataConnect;

class ExecuteQueryRequest extends \Google\Model
{
  
  public $operationName;
  
  public $variables;

  
  public function setOperationName($operationName)
  {
    $this->operationName = $operationName;
  }
  
  public function getOperationName()
  {
    return $this->operationName;
  }
  
  public function setVariables($variables)
  {
    $this->variables = $variables;
  }
  
  public function getVariables()
  {
    return $this->variables;
  }
}


class_alias(ExecuteQueryRequest::class, 'Google_Service_FirebaseDataConnect_ExecuteQueryRequest');
