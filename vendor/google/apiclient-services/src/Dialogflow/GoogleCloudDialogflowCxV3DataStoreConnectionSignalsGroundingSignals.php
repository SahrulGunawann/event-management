<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3DataStoreConnectionSignalsGroundingSignals extends \Google\Model
{
  
  public const DECISION_GROUNDING_DECISION_UNSPECIFIED = 'GROUNDING_DECISION_UNSPECIFIED';
  
  public const DECISION_ACCEPTED_BY_GROUNDING = 'ACCEPTED_BY_GROUNDING';
  
  public const DECISION_REJECTED_BY_GROUNDING = 'REJECTED_BY_GROUNDING';
  
  public const SCORE_GROUNDING_SCORE_BUCKET_UNSPECIFIED = 'GROUNDING_SCORE_BUCKET_UNSPECIFIED';
  
  public const SCORE_VERY_LOW = 'VERY_LOW';
  
  public const SCORE_LOW = 'LOW';
  
  public const SCORE_MEDIUM = 'MEDIUM';
  
  public const SCORE_HIGH = 'HIGH';
  
  public const SCORE_VERY_HIGH = 'VERY_HIGH';
  
  public $decision;
  
  public $score;

  
  public function setDecision($decision)
  {
    $this->decision = $decision;
  }
  
  public function getDecision()
  {
    return $this->decision;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudDialogflowCxV3DataStoreConnectionSignalsGroundingSignals::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3DataStoreConnectionSignalsGroundingSignals');
