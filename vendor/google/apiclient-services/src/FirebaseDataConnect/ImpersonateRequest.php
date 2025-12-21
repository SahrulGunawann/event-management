<?php


namespace Google\Service\FirebaseDataConnect;

class ImpersonateRequest extends \Google\Model
{
  protected $extensionsType = GraphqlRequestExtensions::class;
  protected $extensionsDataType = '';
  
  public $operationName;
  
  public $variables;

  
  public function setExtensions(GraphqlRequestExtensions $extensions)
  {
    $this->extensions = $extensions;
  }
  
  public function getExtensions()
  {
    return $this->extensions;
  }
  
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


class_alias(ImpersonateRequest::class, 'Google_Service_FirebaseDataConnect_ImpersonateRequest');
