<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAnswer extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_STREAMING = 'STREAMING';
  protected $collection_key = 'steps';
  
  public $answerSkippedReasons;
  
  public $answerText;
  protected $blobAttachmentsType = GoogleCloudDiscoveryengineV1alphaAnswerBlobAttachment::class;
  protected $blobAttachmentsDataType = 'array';
  protected $citationsType = GoogleCloudDiscoveryengineV1alphaAnswerCitation::class;
  protected $citationsDataType = 'array';
  
  public $completeTime;
  
  public $createTime;
  
  public $groundingScore;
  protected $groundingSupportsType = GoogleCloudDiscoveryengineV1alphaAnswerGroundingSupport::class;
  protected $groundingSupportsDataType = 'array';
  
  public $name;
  protected $queryUnderstandingInfoType = GoogleCloudDiscoveryengineV1alphaAnswerQueryUnderstandingInfo::class;
  protected $queryUnderstandingInfoDataType = '';
  protected $referencesType = GoogleCloudDiscoveryengineV1alphaAnswerReference::class;
  protected $referencesDataType = 'array';
  
  public $relatedQuestions;
  protected $safetyRatingsType = GoogleCloudDiscoveryengineV1alphaSafetyRating::class;
  protected $safetyRatingsDataType = 'array';
  
  public $state;
  protected $stepsType = GoogleCloudDiscoveryengineV1alphaAnswerStep::class;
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
  
  public function setBlobAttachments($blobAttachments)
  {
    $this->blobAttachments = $blobAttachments;
  }
  
  public function getBlobAttachments()
  {
    return $this->blobAttachments;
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
  public function setGroundingScore($groundingScore)
  {
    $this->groundingScore = $groundingScore;
  }
  public function getGroundingScore()
  {
    return $this->groundingScore;
  }
  
  public function setGroundingSupports($groundingSupports)
  {
    $this->groundingSupports = $groundingSupports;
  }
  
  public function getGroundingSupports()
  {
    return $this->groundingSupports;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQueryUnderstandingInfo(GoogleCloudDiscoveryengineV1alphaAnswerQueryUnderstandingInfo $queryUnderstandingInfo)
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
  
  public function setSafetyRatings($safetyRatings)
  {
    $this->safetyRatings = $safetyRatings;
  }
  
  public function getSafetyRatings()
  {
    return $this->safetyRatings;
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


class_alias(GoogleCloudDiscoveryengineV1alphaAnswer::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAnswer');
