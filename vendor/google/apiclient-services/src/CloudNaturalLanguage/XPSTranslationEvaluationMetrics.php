<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTranslationEvaluationMetrics extends \Google\Model
{
  
  public $baseBleuScore;
  
  public $bleuScore;

  public function setBaseBleuScore($baseBleuScore)
  {
    $this->baseBleuScore = $baseBleuScore;
  }
  public function getBaseBleuScore()
  {
    return $this->baseBleuScore;
  }
  public function setBleuScore($bleuScore)
  {
    $this->bleuScore = $bleuScore;
  }
  public function getBleuScore()
  {
    return $this->bleuScore;
  }
}


class_alias(XPSTranslationEvaluationMetrics::class, 'Google_Service_CloudNaturalLanguage_XPSTranslationEvaluationMetrics');
