<?php


namespace Google\Service\TagManager;

class CreateBuiltInVariableResponse extends \Google\Collection
{
  protected $collection_key = 'builtInVariable';
  protected $builtInVariableType = BuiltInVariable::class;
  protected $builtInVariableDataType = 'array';

  
  public function setBuiltInVariable($builtInVariable)
  {
    $this->builtInVariable = $builtInVariable;
  }
  
  public function getBuiltInVariable()
  {
    return $this->builtInVariable;
  }
}


class_alias(CreateBuiltInVariableResponse::class, 'Google_Service_TagManager_CreateBuiltInVariableResponse');
