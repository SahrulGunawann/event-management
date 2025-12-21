<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListTestCaseExecutionsResponse extends \Google\Collection
{
  protected $collection_key = 'executions';
  protected $executionsType = GoogleCloudIntegrationsV1alphaExecution::class;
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


class_alias(GoogleCloudIntegrationsV1alphaListTestCaseExecutionsResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListTestCaseExecutionsResponse');
