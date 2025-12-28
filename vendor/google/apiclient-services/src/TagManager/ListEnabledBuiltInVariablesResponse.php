<?php


namespace Google\Service\TagManager;

class ListEnabledBuiltInVariablesResponse extends \Google\Collection
{
  protected $collection_key = 'builtInVariable';
  protected $builtInVariableType = BuiltInVariable::class;
  protected $builtInVariableDataType = 'array';
  
  public $nextPageToken;

  
  public function setBuiltInVariable($builtInVariable)
  {
    $this->builtInVariable = $builtInVariable;
  }
  
  public function getBuiltInVariable()
  {
    return $this->builtInVariable;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListEnabledBuiltInVariablesResponse::class, 'Google_Service_TagManager_ListEnabledBuiltInVariablesResponse');
