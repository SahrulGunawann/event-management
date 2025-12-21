<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaOutputResult extends \Google\Model
{
  protected $bigqueryResultType = GoogleCloudDiscoveryengineV1alphaOutputResultBigQueryOutputResult::class;
  protected $bigqueryResultDataType = '';

  
  public function setBigqueryResult(GoogleCloudDiscoveryengineV1alphaOutputResultBigQueryOutputResult $bigqueryResult)
  {
    $this->bigqueryResult = $bigqueryResult;
  }
  
  public function getBigqueryResult()
  {
    return $this->bigqueryResult;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaOutputResult::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaOutputResult');
