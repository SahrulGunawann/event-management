<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1QaScorecardResult extends \Google\Collection
{
  protected $collection_key = 'scoreSources';
  
  public $agentId;
  
  public $conversation;
  
  public $createTime;
  
  public $name;
  
  public $normalizedScore;
  
  public $potentialScore;
  protected $qaAnswersType = GoogleCloudContactcenterinsightsV1alpha1QaAnswer::class;
  protected $qaAnswersDataType = 'array';
  
  public $qaScorecardRevision;
  protected $qaTagResultsType = GoogleCloudContactcenterinsightsV1alpha1QaScorecardResultQaTagResult::class;
  protected $qaTagResultsDataType = 'array';
  
  public $score;
  protected $scoreSourcesType = GoogleCloudContactcenterinsightsV1alpha1QaScorecardResultScoreSource::class;
  protected $scoreSourcesDataType = 'array';

  
  public function setAgentId($agentId)
  {
    $this->agentId = $agentId;
  }
  
  public function getAgentId()
  {
    return $this->agentId;
  }
  
  public function setConversation($conversation)
  {
    $this->conversation = $conversation;
  }
  
  public function getConversation()
  {
    return $this->conversation;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  public function setNormalizedScore($normalizedScore)
  {
    $this->normalizedScore = $normalizedScore;
  }
  public function getNormalizedScore()
  {
    return $this->normalizedScore;
  }
  public function setPotentialScore($potentialScore)
  {
    $this->potentialScore = $potentialScore;
  }
  public function getPotentialScore()
  {
    return $this->potentialScore;
  }
  
  public function setQaAnswers($qaAnswers)
  {
    $this->qaAnswers = $qaAnswers;
  }
  
  public function getQaAnswers()
  {
    return $this->qaAnswers;
  }
  
  public function setQaScorecardRevision($qaScorecardRevision)
  {
    $this->qaScorecardRevision = $qaScorecardRevision;
  }
  
  public function getQaScorecardRevision()
  {
    return $this->qaScorecardRevision;
  }
  
  public function setQaTagResults($qaTagResults)
  {
    $this->qaTagResults = $qaTagResults;
  }
  
  public function getQaTagResults()
  {
    return $this->qaTagResults;
  }
  public function setScore($score)
  {
    $this->score = $score;
  }
  public function getScore()
  {
    return $this->score;
  }
  
  public function setScoreSources($scoreSources)
  {
    $this->scoreSources = $scoreSources;
  }
  
  public function getScoreSources()
  {
    return $this->scoreSources;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1QaScorecardResult::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1QaScorecardResult');
