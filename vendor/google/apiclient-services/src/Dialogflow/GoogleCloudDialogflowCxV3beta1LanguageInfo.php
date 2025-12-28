<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1LanguageInfo extends \Google\Model
{
  
  public $confidenceScore;
  
  public $inputLanguageCode;
  
  public $resolvedLanguageCode;

  
  public function setConfidenceScore($confidenceScore)
  {
    $this->confidenceScore = $confidenceScore;
  }
  
  public function getConfidenceScore()
  {
    return $this->confidenceScore;
  }
  
  public function setInputLanguageCode($inputLanguageCode)
  {
    $this->inputLanguageCode = $inputLanguageCode;
  }
  
  public function getInputLanguageCode()
  {
    return $this->inputLanguageCode;
  }
  
  public function setResolvedLanguageCode($resolvedLanguageCode)
  {
    $this->resolvedLanguageCode = $resolvedLanguageCode;
  }
  
  public function getResolvedLanguageCode()
  {
    return $this->resolvedLanguageCode;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1LanguageInfo::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1LanguageInfo');
