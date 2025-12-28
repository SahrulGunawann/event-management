<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1SuggestTrialsResponse extends \Google\Collection
{
  
  public const STUDY_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STUDY_STATE_ACTIVE = 'ACTIVE';
  
  public const STUDY_STATE_INACTIVE = 'INACTIVE';
  
  public const STUDY_STATE_COMPLETED = 'COMPLETED';
  protected $collection_key = 'trials';
  
  public $endTime;
  
  public $startTime;
  
  public $studyState;
  protected $trialsType = GoogleCloudMlV1Trial::class;
  protected $trialsDataType = 'array';

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStudyState($studyState)
  {
    $this->studyState = $studyState;
  }
  
  public function getStudyState()
  {
    return $this->studyState;
  }
  
  public function setTrials($trials)
  {
    $this->trials = $trials;
  }
  
  public function getTrials()
  {
    return $this->trials;
  }
}


class_alias(GoogleCloudMlV1SuggestTrialsResponse::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1SuggestTrialsResponse');
