<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaAnswer extends \Google\Collection
{
  protected $collection_key = 'steps';
  
  public $answerSkippedReasons;
  
  public $answerText;
  protected $citationsType = GoogleCloudDiscoveryengineV1betaAnswerCitation::class;
  protected $citationsDataType = 'array';
  
  public $completeTime;
  
  public $createTime;
  
  public $name;
  protected $queryUnderstandingInfoType = GoogleCloudDiscoveryengineV1betaAnswerQueryUnderstandingInfo::class;
  protected $queryUnderstandingInfoDataType = '';
  protected $referencesType = GoogleCloudDiscoveryengineV1betaAnswerReference::class;
  protected $referencesDataType = 'array';
  
  public $relatedQuestions;
  
  public $state;
  protected $stepsType = GoogleCloudDiscoveryengineV1betaAnswerStep::class;
  protected $stepsDataType = 'array';

  
  public function setAnswerSkippedReasons($answerSkippedReasons)
  {
    $this->answerSkippedReasons = $answerSkippedReasons;
  }
  
  public function getAnswerSkippedReasons()
  {
    return $this->answerSkippedReasons;
  }
  
  public function setAnswerText($answerText)
  {
    $this->answerText = $answerText;
  }
  
  public function getAnswerText()
  {
    return $this->answerText;
  }
  
  public function setCitations($citations)
  {
    $this->citations = $citations;
  }
  
  public function getCitations()
  {
    return $this->citations;
  }
  
  public function setCompleteTime($completeTime)
  {
    $this->completeTime = $completeTime;
  }
  
  public function getCompleteTime()
  {
    return $this->completeTime;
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
  
  public function setQueryUnderstandingInfo(GoogleCloudDiscoveryengineV1betaAnswerQueryUnderstandingInfo $queryUnderstandingInfo)
  {
    $this->queryUnderstandingInfo = $queryUnderstandingInfo;
  }
  
  public function getQueryUnderstandingInfo()
  {
    return $this->queryUnderstandingInfo;
  }
  
  public function setReferences($references)
  {
    $this->references = $references;
  }
  
  public function getReferences()
  {
    return $this->references;
  }
  
  public function setRelatedQuestions($relatedQuestions)
  {
    $this->relatedQuestions = $relatedQuestions;
  }
  
  public function getRelatedQuestions()
  {
    return $this->relatedQuestions;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSteps($steps)
  {
    $this->steps = $steps;
  }
  
  public function getSteps()
  {
    return $this->steps;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaAnswer::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaAnswer');
