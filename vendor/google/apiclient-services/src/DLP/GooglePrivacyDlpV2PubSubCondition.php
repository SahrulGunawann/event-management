<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2PubSubCondition extends \Google\Model
{
  
  public const MINIMUM_RISK_SCORE_PROFILE_SCORE_BUCKET_UNSPECIFIED = 'PROFILE_SCORE_BUCKET_UNSPECIFIED';
  
  public const MINIMUM_RISK_SCORE_HIGH = 'HIGH';
  
  public const MINIMUM_RISK_SCORE_MEDIUM_OR_HIGH = 'MEDIUM_OR_HIGH';
  
  public const MINIMUM_SENSITIVITY_SCORE_PROFILE_SCORE_BUCKET_UNSPECIFIED = 'PROFILE_SCORE_BUCKET_UNSPECIFIED';
  
  public const MINIMUM_SENSITIVITY_SCORE_HIGH = 'HIGH';
  
  public const MINIMUM_SENSITIVITY_SCORE_MEDIUM_OR_HIGH = 'MEDIUM_OR_HIGH';
  
  public $minimumRiskScore;
  
  public $minimumSensitivityScore;

  
  public function setMinimumRiskScore($minimumRiskScore)
  {
    $this->minimumRiskScore = $minimumRiskScore;
  }
  
  public function getMinimumRiskScore()
  {
    return $this->minimumRiskScore;
  }
  
  public function setMinimumSensitivityScore($minimumSensitivityScore)
  {
    $this->minimumSensitivityScore = $minimumSensitivityScore;
  }
  
  public function getMinimumSensitivityScore()
  {
    return $this->minimumSensitivityScore;
  }
}


class_alias(GooglePrivacyDlpV2PubSubCondition::class, 'Google_Service_DLP_GooglePrivacyDlpV2PubSubCondition');
