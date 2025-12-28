<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListExecutionsResponse extends \Google\Collection
{
  protected $collection_key = 'executions';
  protected $executionInfosType = EnterpriseCrmFrontendsEventbusProtoEventExecutionInfo::class;
  protected $executionInfosDataType = 'array';
  protected $executionsType = GoogleCloudIntegrationsV1alphaExecution::class;
  protected $executionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setExecutionInfos($executionInfos)
  {
    $this->executionInfos = $executionInfos;
  }
  
  public function getExecutionInfos()
  {
    return $this->executionInfos;
  }
  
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


class_alias(GoogleCloudIntegrationsV1alphaListExecutionsResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListExecutionsResponse');
