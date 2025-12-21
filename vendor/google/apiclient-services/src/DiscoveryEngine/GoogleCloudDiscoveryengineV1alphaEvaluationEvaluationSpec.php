<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaEvaluationEvaluationSpec extends \Google\Model
{
  protected $querySetSpecType = GoogleCloudDiscoveryengineV1alphaEvaluationEvaluationSpecQuerySetSpec::class;
  protected $querySetSpecDataType = '';
  protected $searchRequestType = GoogleCloudDiscoveryengineV1alphaSearchRequest::class;
  protected $searchRequestDataType = '';

  
  public function setQuerySetSpec(GoogleCloudDiscoveryengineV1alphaEvaluationEvaluationSpecQuerySetSpec $querySetSpec)
  {
    $this->querySetSpec = $querySetSpec;
  }
  
  public function getQuerySetSpec()
  {
    return $this->querySetSpec;
  }
  
  public function setSearchRequest(GoogleCloudDiscoveryengineV1alphaSearchRequest $searchRequest)
  {
    $this->searchRequest = $searchRequest;
  }
  
  public function getSearchRequest()
  {
    return $this->searchRequest;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaEvaluationEvaluationSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaEvaluationEvaluationSpec');
