<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaAnswerQueryRequestAnswerGenerationSpec extends \Google\Model
{
  
  public $answerLanguageCode;
  
  public $ignoreAdversarialQuery;
  
  public $ignoreNonAnswerSeekingQuery;
  
  public $includeCitations;
  protected $modelSpecType = GoogleCloudDiscoveryengineV1betaAnswerQueryRequestAnswerGenerationSpecModelSpec::class;
  protected $modelSpecDataType = '';
  protected $promptSpecType = GoogleCloudDiscoveryengineV1betaAnswerQueryRequestAnswerGenerationSpecPromptSpec::class;
  protected $promptSpecDataType = '';

  
  public function setAnswerLanguageCode($answerLanguageCode)
  {
    $this->answerLanguageCode = $answerLanguageCode;
  }
  
  public function getAnswerLanguageCode()
  {
    return $this->answerLanguageCode;
  }
  
  public function setIgnoreAdversarialQuery($ignoreAdversarialQuery)
  {
    $this->ignoreAdversarialQuery = $ignoreAdversarialQuery;
  }
  
  public function getIgnoreAdversarialQuery()
  {
    return $this->ignoreAdversarialQuery;
  }
  
  public function setIgnoreNonAnswerSeekingQuery($ignoreNonAnswerSeekingQuery)
  {
    $this->ignoreNonAnswerSeekingQuery = $ignoreNonAnswerSeekingQuery;
  }
  
  public function getIgnoreNonAnswerSeekingQuery()
  {
    return $this->ignoreNonAnswerSeekingQuery;
  }
  
  public function setIncludeCitations($includeCitations)
  {
    $this->includeCitations = $includeCitations;
  }
  
  public function getIncludeCitations()
  {
    return $this->includeCitations;
  }
  
  public function setModelSpec(GoogleCloudDiscoveryengineV1betaAnswerQueryRequestAnswerGenerationSpecModelSpec $modelSpec)
  {
    $this->modelSpec = $modelSpec;
  }
  
  public function getModelSpec()
  {
    return $this->modelSpec;
  }
  
  public function setPromptSpec(GoogleCloudDiscoveryengineV1betaAnswerQueryRequestAnswerGenerationSpecPromptSpec $promptSpec)
  {
    $this->promptSpec = $promptSpec;
  }
  
  public function getPromptSpec()
  {
    return $this->promptSpec;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaAnswerQueryRequestAnswerGenerationSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaAnswerQueryRequestAnswerGenerationSpec');
