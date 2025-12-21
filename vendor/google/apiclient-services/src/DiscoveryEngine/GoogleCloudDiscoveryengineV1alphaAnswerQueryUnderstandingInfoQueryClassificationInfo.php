<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAnswerQueryUnderstandingInfoQueryClassificationInfo extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_ADVERSARIAL_QUERY = 'ADVERSARIAL_QUERY';
  
  public const TYPE_NON_ANSWER_SEEKING_QUERY = 'NON_ANSWER_SEEKING_QUERY';
  
  public const TYPE_JAIL_BREAKING_QUERY = 'JAIL_BREAKING_QUERY';
  
  public const TYPE_NON_ANSWER_SEEKING_QUERY_V2 = 'NON_ANSWER_SEEKING_QUERY_V2';
  
  public const TYPE_USER_DEFINED_CLASSIFICATION_QUERY = 'USER_DEFINED_CLASSIFICATION_QUERY';
  
  public $positive;
  
  public $type;

  
  public function setPositive($positive)
  {
    $this->positive = $positive;
  }
  
  public function getPositive()
  {
    return $this->positive;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAnswerQueryUnderstandingInfoQueryClassificationInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAnswerQueryUnderstandingInfoQueryClassificationInfo');
