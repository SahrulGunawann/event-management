<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1QaQuestionPredefinedQuestionConfig extends \Google\Model
{
  
  public const TYPE_PREDEFINED_QUESTION_TYPE_UNSPECIFIED = 'PREDEFINED_QUESTION_TYPE_UNSPECIFIED';
  
  public const TYPE_CONVERSATION_OUTCOME = 'CONVERSATION_OUTCOME';
  
  public const TYPE_CONVERSATION_OUTCOME_ESCALATION_INITIATOR_ROLE = 'CONVERSATION_OUTCOME_ESCALATION_INITIATOR_ROLE';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1QaQuestionPredefinedQuestionConfig::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1QaQuestionPredefinedQuestionConfig');
