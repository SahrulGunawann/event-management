<?php


namespace Google\Service\Eventarc;

class ListPipelinesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $pipelinesType = Pipeline::class;
  protected $pipelinesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPipelines($pipelines)
  {
    $this->pipelines = $pipelines;
  }
  
  public function getPipelines()
  {
    return $this->pipelines;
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


class_alias(ListPipelinesResponse::class, 'Google_Service_Eventarc_ListPipelinesResponse');
