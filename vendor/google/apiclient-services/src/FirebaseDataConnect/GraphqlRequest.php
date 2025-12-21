<?php


namespace Google\Service\FirebaseDataConnect;

class GraphqlRequest extends \Google\Model
{
  protected $extensionsType = GraphqlRequestExtensions::class;
  protected $extensionsDataType = '';
  
  public $operationName;
  
  public $query;
  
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
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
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


class_alias(GraphqlRequest::class, 'Google_Service_FirebaseDataConnect_GraphqlRequest');
