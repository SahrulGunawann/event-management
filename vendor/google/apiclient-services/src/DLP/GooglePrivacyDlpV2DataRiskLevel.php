<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DataRiskLevel extends \Google\Model
{
  
  public const SCORE_RISK_SCORE_UNSPECIFIED = 'RISK_SCORE_UNSPECIFIED';
  
  public const SCORE_RISK_LOW = 'RISK_LOW';
  
  public const SCORE_RISK_UNKNOWN = 'RISK_UNKNOWN';
  
  public const SCORE_RISK_MODERATE = 'RISK_MODERATE';
  
  public const SCORE_RISK_HIGH = 'RISK_HIGH';
  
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


class_alias(GooglePrivacyDlpV2DataRiskLevel::class, 'Google_Service_DLP_GooglePrivacyDlpV2DataRiskLevel');
