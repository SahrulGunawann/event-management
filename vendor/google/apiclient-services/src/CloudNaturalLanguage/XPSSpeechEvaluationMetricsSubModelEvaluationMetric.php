<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSSpeechEvaluationMetricsSubModelEvaluationMetric extends \Google\Model
{
  public const BIASING_MODEL_TYPE_BIASING_MODEL_TYPE_UNSPECIFIED = 'BIASING_MODEL_TYPE_UNSPECIFIED';
  
  public const BIASING_MODEL_TYPE_COMMAND_AND_SEARCH = 'COMMAND_AND_SEARCH';
  
  public const BIASING_MODEL_TYPE_PHONE_CALL = 'PHONE_CALL';
  
  public const BIASING_MODEL_TYPE_VIDEO = 'VIDEO';
  
  public const BIASING_MODEL_TYPE_DEFAULT = 'DEFAULT';
  
  public $biasingModelType;
  
  public $isEnhancedModel;
  
  public $numDeletions;
  
  public $numInsertions;
  
  public $numSubstitutions;
  
  public $numUtterances;
  
  public $numWords;
  
  public $sentenceAccuracy;
  
  public $wer;

  
  public function setBiasingModelType($biasingModelType)
  {
    $this->biasingModelType = $biasingModelType;
  }
  
  public function getBiasingModelType()
  {
    return $this->biasingModelType;
  }
  
  public function setIsEnhancedModel($isEnhancedModel)
  {
    $this->isEnhancedModel = $isEnhancedModel;
  }
  
  public function getIsEnhancedModel()
  {
    return $this->isEnhancedModel;
  }
  
  public function setNumDeletions($numDeletions)
  {
    $this->numDeletions = $numDeletions;
  }
  
  public function getNumDeletions()
  {
    return $this->numDeletions;
  }
  
  public function setNumInsertions($numInsertions)
  {
    $this->numInsertions = $numInsertions;
  }
  
  public function getNumInsertions()
  {
    return $this->numInsertions;
  }
  
  public function setNumSubstitutions($numSubstitutions)
  {
    $this->numSubstitutions = $numSubstitutions;
  }
  
  public function getNumSubstitutions()
  {
    return $this->numSubstitutions;
  }
  
  public function setNumUtterances($numUtterances)
  {
    $this->numUtterances = $numUtterances;
  }
  
  public function getNumUtterances()
  {
    return $this->numUtterances;
  }
  
  public function setNumWords($numWords)
  {
    $this->numWords = $numWords;
  }
  
  public function getNumWords()
  {
    return $this->numWords;
  }
  public function setSentenceAccuracy($sentenceAccuracy)
  {
    $this->sentenceAccuracy = $sentenceAccuracy;
  }
  public function getSentenceAccuracy()
  {
    return $this->sentenceAccuracy;
  }
  public function setWer($wer)
  {
    $this->wer = $wer;
  }
  public function getWer()
  {
    return $this->wer;
  }
}


class_alias(XPSSpeechEvaluationMetricsSubModelEvaluationMetric::class, 'Google_Service_CloudNaturalLanguage_XPSSpeechEvaluationMetricsSubModelEvaluationMetric');
