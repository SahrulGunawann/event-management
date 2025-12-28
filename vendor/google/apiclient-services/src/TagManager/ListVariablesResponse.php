<?php


namespace Google\Service\TagManager;

class ListVariablesResponse extends \Google\Collection
{
  protected $collection_key = 'variable';
  
  public $nextPageToken;
  protected $variableType = Variable::class;
  protected $variableDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setVariable($variable)
  {
    $this->variable = $variable;
  }
  
  public function getVariable()
  {
    return $this->variable;
  }
}


class_alias(ListVariablesResponse::class, 'Google_Service_TagManager_ListVariablesResponse');
