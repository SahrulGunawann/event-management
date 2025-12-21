<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1RecaptchaEnterpriseConfigRiskAnalysis extends \Google\Model
{
  
  public $minValidScore;

  
  public function setMinValidScore($minValidScore)
  {
    $this->minValidScore = $minValidScore;
  }
  
  public function getMinValidScore()
  {
    return $this->minValidScore;
  }
}


class_alias(GoogleFirebaseAppcheckV1RecaptchaEnterpriseConfigRiskAnalysis::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1RecaptchaEnterpriseConfigRiskAnalysis');
