<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerQueryRequestQueryUnderstandingSpecQueryRephraserSpec extends \Google\Model
{
  
  public $disable;
  
  public $maxRephraseSteps;
  protected $modelSpecType = GoogleCloudDiscoveryengineV1AnswerQueryRequestQueryUnderstandingSpecQueryRephraserSpecModelSpec::class;
  protected $modelSpecDataType = '';

  
  public function setDisable($disable)
  {
    $this->disable = $disable;
  }
  
  public function getDisable()
  {
    return $this->disable;
  }
  
  public function setMaxRephraseSteps($maxRephraseSteps)
  {
    $this->maxRephraseSteps = $maxRephraseSteps;
  }
  
  public function getMaxRephraseSteps()
  {
    return $this->maxRephraseSteps;
  }
  
  public function setModelSpec(GoogleCloudDiscoveryengineV1AnswerQueryRequestQueryUnderstandingSpecQueryRephraserSpecModelSpec $modelSpec)
  {
    $this->modelSpec = $modelSpec;
  }
  
  public function getModelSpec()
  {
    return $this->modelSpec;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AnswerQueryRequestQueryUnderstandingSpecQueryRephraserSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerQueryRequestQueryUnderstandingSpecQueryRephraserSpec');
