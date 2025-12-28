<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListExecutionsResponse extends \Google\Collection
{
  protected $collection_key = 'executions';
  protected $executionsType = GoogleCloudAiplatformV1Execution::class;
  protected $executionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setExecutions($executions)
  {
    $this->executions = $executions;
  }
  
  public function getExecutions()
  {
    return $this->executions;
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


class_alias(GoogleCloudAiplatformV1ListExecutionsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListExecutionsResponse');
