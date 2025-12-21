<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaEvaluationEvaluationSpec extends \Google\Model
{
  protected $querySetSpecType = GoogleCloudDiscoveryengineV1betaEvaluationEvaluationSpecQuerySetSpec::class;
  protected $querySetSpecDataType = '';
  protected $searchRequestType = GoogleCloudDiscoveryengineV1betaSearchRequest::class;
  protected $searchRequestDataType = '';

  
  public function setQuerySetSpec(GoogleCloudDiscoveryengineV1betaEvaluationEvaluationSpecQuerySetSpec $querySetSpec)
  {
    $this->querySetSpec = $querySetSpec;
  }
  
  public function getQuerySetSpec()
  {
    return $this->querySetSpec;
  }
  
  public function setSearchRequest(GoogleCloudDiscoveryengineV1betaSearchRequest $searchRequest)
  {
    $this->searchRequest = $searchRequest;
  }
  
  public function getSearchRequest()
  {
    return $this->searchRequest;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaEvaluationEvaluationSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaEvaluationEvaluationSpec');
