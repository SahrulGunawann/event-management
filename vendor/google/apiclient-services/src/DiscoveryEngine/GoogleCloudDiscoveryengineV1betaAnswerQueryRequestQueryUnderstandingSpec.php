<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaAnswerQueryRequestQueryUnderstandingSpec extends \Google\Model
{
  protected $queryClassificationSpecType = GoogleCloudDiscoveryengineV1betaAnswerQueryRequestQueryUnderstandingSpecQueryClassificationSpec::class;
  protected $queryClassificationSpecDataType = '';
  protected $queryRephraserSpecType = GoogleCloudDiscoveryengineV1betaAnswerQueryRequestQueryUnderstandingSpecQueryRephraserSpec::class;
  protected $queryRephraserSpecDataType = '';

  
  public function setQueryClassificationSpec(GoogleCloudDiscoveryengineV1betaAnswerQueryRequestQueryUnderstandingSpecQueryClassificationSpec $queryClassificationSpec)
  {
    $this->queryClassificationSpec = $queryClassificationSpec;
  }
  
  public function getQueryClassificationSpec()
  {
    return $this->queryClassificationSpec;
  }
  
  public function setQueryRephraserSpec(GoogleCloudDiscoveryengineV1betaAnswerQueryRequestQueryUnderstandingSpecQueryRephraserSpec $queryRephraserSpec)
  {
    $this->queryRephraserSpec = $queryRephraserSpec;
  }
  
  public function getQueryRephraserSpec()
  {
    return $this->queryRephraserSpec;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaAnswerQueryRequestQueryUnderstandingSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaAnswerQueryRequestQueryUnderstandingSpec');
