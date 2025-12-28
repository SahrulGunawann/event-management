<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ImageClassificationConfig extends \Google\Model
{
  public const ANSWER_AGGREGATION_TYPE_STRING_AGGREGATION_TYPE_UNSPECIFIED = 'STRING_AGGREGATION_TYPE_UNSPECIFIED';
  
  public const ANSWER_AGGREGATION_TYPE_MAJORITY_VOTE = 'MAJORITY_VOTE';
  
  public const ANSWER_AGGREGATION_TYPE_UNANIMOUS_VOTE = 'UNANIMOUS_VOTE';
  
  public const ANSWER_AGGREGATION_TYPE_NO_AGGREGATION = 'NO_AGGREGATION';
  
  public $allowMultiLabel;
  
  public $annotationSpecSet;
  
  public $answerAggregationType;

  
  public function setAllowMultiLabel($allowMultiLabel)
  {
    $this->allowMultiLabel = $allowMultiLabel;
  }
  
  public function getAllowMultiLabel()
  {
    return $this->allowMultiLabel;
  }
  
  public function setAnnotationSpecSet($annotationSpecSet)
  {
    $this->annotationSpecSet = $annotationSpecSet;
  }
  
  public function getAnnotationSpecSet()
  {
    return $this->annotationSpecSet;
  }
  
  public function setAnswerAggregationType($answerAggregationType)
  {
    $this->answerAggregationType = $answerAggregationType;
  }
  
  public function getAnswerAggregationType()
  {
    return $this->answerAggregationType;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1ImageClassificationConfig::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ImageClassificationConfig');
