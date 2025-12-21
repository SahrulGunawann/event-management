<?php


namespace Google\Service\Dataform;

class ListCompilationResultsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $compilationResultsType = CompilationResult::class;
  protected $compilationResultsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setCompilationResults($compilationResults)
  {
    $this->compilationResults = $compilationResults;
  }
  
  public function getCompilationResults()
  {
    return $this->compilationResults;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListCompilationResultsResponse::class, 'Google_Service_Dataform_ListCompilationResultsResponse');
