<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQueryOperationMode extends \Google\Model
{
  protected $joinConfigType = GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQueryOperationModeJoinConfig::class;
  protected $joinConfigDataType = '';
  public $joinConfig;
  
  public $operationType;
  protected $unionConfigType = GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQueryOperationModeUnionConfig::class;
  protected $unionConfigDataType = '';
  public $unionConfig;

  
  public function setJoinConfig(GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQueryOperationModeJoinConfig $joinConfig)
  {
    $this->joinConfig = $joinConfig;
  }
  
  public function getJoinConfig()
  {
    return $this->joinConfig;
  }
  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setUnionConfig(GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQueryOperationModeUnionConfig $unionConfig)
  {
    $this->unionConfig = $unionConfig;
  }
  
  public function getUnionConfig()
  {
    return $this->unionConfig;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQueryOperationMode::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQueryOperationMode');
