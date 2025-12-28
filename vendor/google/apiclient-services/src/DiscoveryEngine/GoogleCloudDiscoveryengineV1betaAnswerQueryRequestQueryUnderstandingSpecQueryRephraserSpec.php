<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaAnswerQueryRequestQueryUnderstandingSpecQueryRephraserSpec extends \Google\Model
{
  
  public $disable;
  
  public $maxRephraseSteps;

  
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
}


class_alias(GoogleCloudDiscoveryengineV1betaAnswerQueryRequestQueryUnderstandingSpecQueryRephraserSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaAnswerQueryRequestQueryUnderstandingSpecQueryRephraserSpec');
