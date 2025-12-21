<?php


namespace Google\Service\Dataform;

class QueryCompilationResultActionsResponse extends \Google\Collection
{
  protected $collection_key = 'compilationResultActions';
  protected $compilationResultActionsType = CompilationResultAction::class;
  protected $compilationResultActionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCompilationResultActions($compilationResultActions)
  {
    $this->compilationResultActions = $compilationResultActions;
  }
  
  public function getCompilationResultActions()
  {
    return $this->compilationResultActions;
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


class_alias(QueryCompilationResultActionsResponse::class, 'Google_Service_Dataform_QueryCompilationResultActionsResponse');
