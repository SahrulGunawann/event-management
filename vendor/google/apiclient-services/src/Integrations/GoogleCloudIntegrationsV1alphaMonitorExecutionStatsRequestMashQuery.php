<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQuery extends \Google\Model
{
  protected $firstQueryType = GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQueryComponent::class;
  protected $firstQueryDataType = '';
  public $firstQuery;
  protected $operationModeType = GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQueryOperationMode::class;
  protected $operationModeDataType = '';
  public $operationMode;
  protected $secondQueryType = GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQueryComponent::class;
  protected $secondQueryDataType = '';
  public $secondQuery;

  
  public function setFirstQuery(GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQueryComponent $firstQuery)
  {
    $this->firstQuery = $firstQuery;
  }
  
  public function getFirstQuery()
  {
    return $this->firstQuery;
  }
  
  public function setOperationMode(GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQueryOperationMode $operationMode)
  {
    $this->operationMode = $operationMode;
  }
  
  public function getOperationMode()
  {
    return $this->operationMode;
  }
  
  public function setSecondQuery(GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQueryComponent $secondQuery)
  {
    $this->secondQuery = $secondQuery;
  }
  
  public function getSecondQuery()
  {
    return $this->secondQuery;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQuery::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQuery');
