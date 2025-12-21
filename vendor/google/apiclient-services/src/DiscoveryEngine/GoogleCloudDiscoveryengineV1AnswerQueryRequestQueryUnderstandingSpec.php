<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerQueryRequestQueryUnderstandingSpec extends \Google\Model
{
  
  public $disableSpellCorrection;
  protected $queryClassificationSpecType = GoogleCloudDiscoveryengineV1AnswerQueryRequestQueryUnderstandingSpecQueryClassificationSpec::class;
  protected $queryClassificationSpecDataType = '';
  protected $queryRephraserSpecType = GoogleCloudDiscoveryengineV1AnswerQueryRequestQueryUnderstandingSpecQueryRephraserSpec::class;
  protected $queryRephraserSpecDataType = '';

  
  public function setDisableSpellCorrection($disableSpellCorrection)
  {
    $this->disableSpellCorrection = $disableSpellCorrection;
  }
  
  public function getDisableSpellCorrection()
  {
    return $this->disableSpellCorrection;
  }
  
  public function setQueryClassificationSpec(GoogleCloudDiscoveryengineV1AnswerQueryRequestQueryUnderstandingSpecQueryClassificationSpec $queryClassificationSpec)
  {
    $this->queryClassificationSpec = $queryClassificationSpec;
  }
  
  public function getQueryClassificationSpec()
  {
    return $this->queryClassificationSpec;
  }
  
  public function setQueryRephraserSpec(GoogleCloudDiscoveryengineV1AnswerQueryRequestQueryUnderstandingSpecQueryRephraserSpec $queryRephraserSpec)
  {
    $this->queryRephraserSpec = $queryRephraserSpec;
  }
  
  public function getQueryRephraserSpec()
  {
    return $this->queryRephraserSpec;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AnswerQueryRequestQueryUnderstandingSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerQueryRequestQueryUnderstandingSpec');
