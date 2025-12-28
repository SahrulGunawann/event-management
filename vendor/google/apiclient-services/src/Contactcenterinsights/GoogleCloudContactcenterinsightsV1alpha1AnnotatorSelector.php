<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1AnnotatorSelector extends \Google\Collection
{
  protected $collection_key = 'phraseMatchers';
  
  public $issueModels;
  
  public $phraseMatchers;
  protected $qaConfigType = GoogleCloudContactcenterinsightsV1alpha1AnnotatorSelectorQaConfig::class;
  protected $qaConfigDataType = '';
  
  public $runEntityAnnotator;
  
  public $runIntentAnnotator;
  
  public $runInterruptionAnnotator;
  
  public $runIssueModelAnnotator;
  
  public $runPhraseMatcherAnnotator;
  
  public $runQaAnnotator;
  
  public $runSentimentAnnotator;
  
  public $runSilenceAnnotator;
  
  public $runSummarizationAnnotator;
  protected $summarizationConfigType = GoogleCloudContactcenterinsightsV1alpha1AnnotatorSelectorSummarizationConfig::class;
  protected $summarizationConfigDataType = '';

  
  public function setIssueModels($issueModels)
  {
    $this->issueModels = $issueModels;
  }
  
  public function getIssueModels()
  {
    return $this->issueModels;
  }
  
  public function setPhraseMatchers($phraseMatchers)
  {
    $this->phraseMatchers = $phraseMatchers;
  }
  
  public function getPhraseMatchers()
  {
    return $this->phraseMatchers;
  }
  
  public function setQaConfig(GoogleCloudContactcenterinsightsV1alpha1AnnotatorSelectorQaConfig $qaConfig)
  {
    $this->qaConfig = $qaConfig;
  }
  
  public function getQaConfig()
  {
    return $this->qaConfig;
  }
  
  public function setRunEntityAnnotator($runEntityAnnotator)
  {
    $this->runEntityAnnotator = $runEntityAnnotator;
  }
  
  public function getRunEntityAnnotator()
  {
    return $this->runEntityAnnotator;
  }
  
  public function setRunIntentAnnotator($runIntentAnnotator)
  {
    $this->runIntentAnnotator = $runIntentAnnotator;
  }
  
  public function getRunIntentAnnotator()
  {
    return $this->runIntentAnnotator;
  }
  
  public function setRunInterruptionAnnotator($runInterruptionAnnotator)
  {
    $this->runInterruptionAnnotator = $runInterruptionAnnotator;
  }
  
  public function getRunInterruptionAnnotator()
  {
    return $this->runInterruptionAnnotator;
  }
  
  public function setRunIssueModelAnnotator($runIssueModelAnnotator)
  {
    $this->runIssueModelAnnotator = $runIssueModelAnnotator;
  }
  
  public function getRunIssueModelAnnotator()
  {
    return $this->runIssueModelAnnotator;
  }
  
  public function setRunPhraseMatcherAnnotator($runPhraseMatcherAnnotator)
  {
    $this->runPhraseMatcherAnnotator = $runPhraseMatcherAnnotator;
  }
  
  public function getRunPhraseMatcherAnnotator()
  {
    return $this->runPhraseMatcherAnnotator;
  }
  
  public function setRunQaAnnotator($runQaAnnotator)
  {
    $this->runQaAnnotator = $runQaAnnotator;
  }
  
  public function getRunQaAnnotator()
  {
    return $this->runQaAnnotator;
  }
  
  public function setRunSentimentAnnotator($runSentimentAnnotator)
  {
    $this->runSentimentAnnotator = $runSentimentAnnotator;
  }
  
  public function getRunSentimentAnnotator()
  {
    return $this->runSentimentAnnotator;
  }
  
  public function setRunSilenceAnnotator($runSilenceAnnotator)
  {
    $this->runSilenceAnnotator = $runSilenceAnnotator;
  }
  
  public function getRunSilenceAnnotator()
  {
    return $this->runSilenceAnnotator;
  }
  
  public function setRunSummarizationAnnotator($runSummarizationAnnotator)
  {
    $this->runSummarizationAnnotator = $runSummarizationAnnotator;
  }
  
  public function getRunSummarizationAnnotator()
  {
    return $this->runSummarizationAnnotator;
  }
  
  public function setSummarizationConfig(GoogleCloudContactcenterinsightsV1alpha1AnnotatorSelectorSummarizationConfig $summarizationConfig)
  {
    $this->summarizationConfig = $summarizationConfig;
  }
  
  public function getSummarizationConfig()
  {
    return $this->summarizationConfig;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1AnnotatorSelector::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1AnnotatorSelector');
