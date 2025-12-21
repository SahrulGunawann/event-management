<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FindNeighborsRequest extends \Google\Collection
{
  protected $collection_key = 'queries';
  
  public $deployedIndexId;
  protected $queriesType = GoogleCloudAiplatformV1FindNeighborsRequestQuery::class;
  protected $queriesDataType = 'array';
  
  public $returnFullDatapoint;

  
  public function setDeployedIndexId($deployedIndexId)
  {
    $this->deployedIndexId = $deployedIndexId;
  }
  
  public function getDeployedIndexId()
  {
    return $this->deployedIndexId;
  }
  
  public function setQueries($queries)
  {
    $this->queries = $queries;
  }
  
  public function getQueries()
  {
    return $this->queries;
  }
  
  public function setReturnFullDatapoint($returnFullDatapoint)
  {
    $this->returnFullDatapoint = $returnFullDatapoint;
  }
  
  public function getReturnFullDatapoint()
  {
    return $this->returnFullDatapoint;
  }
}


class_alias(GoogleCloudAiplatformV1FindNeighborsRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FindNeighborsRequest');
