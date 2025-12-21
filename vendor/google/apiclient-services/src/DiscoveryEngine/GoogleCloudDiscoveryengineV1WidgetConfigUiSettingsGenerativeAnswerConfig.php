<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsGenerativeAnswerConfig extends \Google\Model
{
  
  public const IMAGE_SOURCE_IMAGE_SOURCE_UNSPECIFIED = 'IMAGE_SOURCE_UNSPECIFIED';
  
  public const IMAGE_SOURCE_ALL_AVAILABLE_SOURCES = 'ALL_AVAILABLE_SOURCES';
  
  public const IMAGE_SOURCE_CORPUS_IMAGE_ONLY = 'CORPUS_IMAGE_ONLY';
  
  public const IMAGE_SOURCE_FIGURE_GENERATION_ONLY = 'FIGURE_GENERATION_ONLY';
  
  public $disableRelatedQuestions;
  
  public $ignoreAdversarialQuery;
  
  public $ignoreLowRelevantContent;
  
  public $ignoreNonAnswerSeekingQuery;
  
  public $imageSource;
  
  public $languageCode;
  
  public $maxRephraseSteps;
  
  public $modelPromptPreamble;
  
  public $modelVersion;
  
  public $resultCount;

  
  public function setDisableRelatedQuestions($disableRelatedQuestions)
  {
    $this->disableRelatedQuestions = $disableRelatedQuestions;
  }
  
  public function getDisableRelatedQuestions()
  {
    return $this->disableRelatedQuestions;
  }
  
  public function setIgnoreAdversarialQuery($ignoreAdversarialQuery)
  {
    $this->ignoreAdversarialQuery = $ignoreAdversarialQuery;
  }
  
  public function getIgnoreAdversarialQuery()
  {
    return $this->ignoreAdversarialQuery;
  }
  
  public function setIgnoreLowRelevantContent($ignoreLowRelevantContent)
  {
    $this->ignoreLowRelevantContent = $ignoreLowRelevantContent;
  }
  
  public function getIgnoreLowRelevantContent()
  {
    return $this->ignoreLowRelevantContent;
  }
  
  public function setIgnoreNonAnswerSeekingQuery($ignoreNonAnswerSeekingQuery)
  {
    $this->ignoreNonAnswerSeekingQuery = $ignoreNonAnswerSeekingQuery;
  }
  
  public function getIgnoreNonAnswerSeekingQuery()
  {
    return $this->ignoreNonAnswerSeekingQuery;
  }
  
  public function setImageSource($imageSource)
  {
    $this->imageSource = $imageSource;
  }
  
  public function getImageSource()
  {
    return $this->imageSource;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setMaxRephraseSteps($maxRephraseSteps)
  {
    $this->maxRephraseSteps = $maxRephraseSteps;
  }
  
  public function getMaxRephraseSteps()
  {
    return $this->maxRephraseSteps;
  }
  
  public function setModelPromptPreamble($modelPromptPreamble)
  {
    $this->modelPromptPreamble = $modelPromptPreamble;
  }
  
  public function getModelPromptPreamble()
  {
    return $this->modelPromptPreamble;
  }
  
  public function setModelVersion($modelVersion)
  {
    $this->modelVersion = $modelVersion;
  }
  
  public function getModelVersion()
  {
    return $this->modelVersion;
  }
  
  public function setResultCount($resultCount)
  {
    $this->resultCount = $resultCount;
  }
  
  public function getResultCount()
  {
    return $this->resultCount;
  }
}


class_alias(GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsGenerativeAnswerConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsGenerativeAnswerConfig');
