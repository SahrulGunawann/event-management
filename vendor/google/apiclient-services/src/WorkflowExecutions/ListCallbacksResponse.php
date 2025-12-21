<?php


namespace Google\Service\WorkflowExecutions;

class ListCallbacksResponse extends \Google\Collection
{
  protected $collection_key = 'callbacks';
  protected $callbacksType = Callback::class;
  protected $callbacksDataType = 'array';
  
  public $nextPageToken;

  
  public function setCallbacks($callbacks)
  {
    $this->callbacks = $callbacks;
  }
  
  public function getCallbacks()
  {
    return $this->callbacks;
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


class_alias(ListCallbacksResponse::class, 'Google_Service_WorkflowExecutions_ListCallbacksResponse');
