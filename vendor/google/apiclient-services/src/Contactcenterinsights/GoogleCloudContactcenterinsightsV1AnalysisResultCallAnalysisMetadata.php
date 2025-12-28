<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1AnalysisResultCallAnalysisMetadata extends \Google\Collection
{
  protected $collection_key = 'sentiments';
  protected $annotationsType = GoogleCloudContactcenterinsightsV1CallAnnotation::class;
  protected $annotationsDataType = 'array';
  protected $entitiesType = GoogleCloudContactcenterinsightsV1Entity::class;
  protected $entitiesDataType = 'map';
  protected $intentsType = GoogleCloudContactcenterinsightsV1Intent::class;
  protected $intentsDataType = 'map';
  protected $issueModelResultType = GoogleCloudContactcenterinsightsV1IssueModelResult::class;
  protected $issueModelResultDataType = '';
  protected $phraseMatchersType = GoogleCloudContactcenterinsightsV1PhraseMatchData::class;
  protected $phraseMatchersDataType = 'map';
  protected $qaScorecardResultsType = GoogleCloudContactcenterinsightsV1QaScorecardResult::class;
  protected $qaScorecardResultsDataType = 'array';
  protected $sentimentsType = GoogleCloudContactcenterinsightsV1ConversationLevelSentiment::class;
  protected $sentimentsDataType = 'array';
  protected $silenceType = GoogleCloudContactcenterinsightsV1ConversationLevelSilence::class;
  protected $silenceDataType = '';

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setEntities($entities)
  {
    $this->entities = $entities;
  }
  
  public function getEntities()
  {
    return $this->entities;
  }
  
  public function setIntents($intents)
  {
    $this->intents = $intents;
  }
  
  public function getIntents()
  {
    return $this->intents;
  }
  
  public function setIssueModelResult(GoogleCloudContactcenterinsightsV1IssueModelResult $issueModelResult)
  {
    $this->issueModelResult = $issueModelResult;
  }
  
  public function getIssueModelResult()
  {
    return $this->issueModelResult;
  }
  
  public function setPhraseMatchers($phraseMatchers)
  {
    $this->phraseMatchers = $phraseMatchers;
  }
  
  public function getPhraseMatchers()
  {
    return $this->phraseMatchers;
  }
  
  public function setQaScorecardResults($qaScorecardResults)
  {
    $this->qaScorecardResults = $qaScorecardResults;
  }
  
  public function getQaScorecardResults()
  {
    return $this->qaScorecardResults;
  }
  
  public function setSentiments($sentiments)
  {
    $this->sentiments = $sentiments;
  }
  
  public function getSentiments()
  {
    return $this->sentiments;
  }
  
  public function setSilence(GoogleCloudContactcenterinsightsV1ConversationLevelSilence $silence)
  {
    $this->silence = $silence;
  }
  
  public function getSilence()
  {
    return $this->silence;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1AnalysisResultCallAnalysisMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1AnalysisResultCallAnalysisMetadata');
