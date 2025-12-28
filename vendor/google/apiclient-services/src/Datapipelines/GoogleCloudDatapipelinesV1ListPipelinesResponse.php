<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1ListPipelinesResponse extends \Google\Collection
{
  protected $collection_key = 'pipelines';
  
  public $nextPageToken;
  protected $pipelinesType = GoogleCloudDatapipelinesV1Pipeline::class;
  protected $pipelinesDataType = 'array';

  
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
}


class_alias(GoogleCloudDatapipelinesV1ListPipelinesResponse::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1ListPipelinesResponse');
