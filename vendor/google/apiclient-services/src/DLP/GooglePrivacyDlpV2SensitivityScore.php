<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2SensitivityScore extends \Google\Model
{
  
  public const SCORE_SENSITIVITY_SCORE_UNSPECIFIED = 'SENSITIVITY_SCORE_UNSPECIFIED';
  
  public const SCORE_SENSITIVITY_LOW = 'SENSITIVITY_LOW';
  
  public const SCORE_SENSITIVITY_UNKNOWN = 'SENSITIVITY_UNKNOWN';
  
  public const SCORE_SENSITIVITY_MODERATE = 'SENSITIVITY_MODERATE';
  
  public const SCORE_SENSITIVITY_HIGH = 'SENSITIVITY_HIGH';
  
  public $score;

  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GooglePrivacyDlpV2SensitivityScore::class, 'Google_Service_DLP_GooglePrivacyDlpV2SensitivityScore');
