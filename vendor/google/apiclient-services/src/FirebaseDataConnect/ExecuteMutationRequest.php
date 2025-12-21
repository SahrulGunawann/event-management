<?php


namespace Google\Service\FirebaseDataConnect;

class ExecuteMutationRequest extends \Google\Model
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


class_alias(ExecuteMutationRequest::class, 'Google_Service_FirebaseDataConnect_ExecuteMutationRequest');
