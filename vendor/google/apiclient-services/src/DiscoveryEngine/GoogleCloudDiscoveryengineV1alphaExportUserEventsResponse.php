<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaExportUserEventsResponse extends \Google\Model
{
  protected $outputResultType = GoogleCloudDiscoveryengineV1alphaOutputResult::class;
  protected $outputResultDataType = '';
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';

  
  public function setOutputResult(GoogleCloudDiscoveryengineV1alphaOutputResult $outputResult)
  {
    $this->outputResult = $outputResult;
  }
  
  public function getOutputResult()
  {
    return $this->outputResult;
  }
  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaExportUserEventsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaExportUserEventsResponse');
