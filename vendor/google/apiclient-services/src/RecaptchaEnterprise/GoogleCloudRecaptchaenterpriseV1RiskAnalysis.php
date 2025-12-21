<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1RiskAnalysis extends \Google\Collection
{
  
  public const CHALLENGE_CHALLENGE_UNSPECIFIED = 'CHALLENGE_UNSPECIFIED';
  
  public const CHALLENGE_NOCAPTCHA = 'NOCAPTCHA';
  
  public const CHALLENGE_PASSED = 'PASSED';
  
  public const CHALLENGE_FAILED = 'FAILED';
  protected $collection_key = 'verifiedBots';
  
  public $challenge;
  
  public $extendedVerdictReasons;
  
  public $reasons;
  
  public $score;
  protected $verifiedBotsType = GoogleCloudRecaptchaenterpriseV1Bot::class;
  protected $verifiedBotsDataType = 'array';

  
  public function setChallenge($challenge)
  {
    $this->challenge = $challenge;
  }
  
  public function getChallenge()
  {
    return $this->challenge;
  }
  
  public function setExtendedVerdictReasons($extendedVerdictReasons)
  {
    $this->extendedVerdictReasons = $extendedVerdictReasons;
  }
  
  public function getExtendedVerdictReasons()
  {
    return $this->extendedVerdictReasons;
  }
  
  public function setReasons($reasons)
  {
    $this->reasons = $reasons;
  }
  
  public function getReasons()
  {
    return $this->reasons;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
  
  public function setVerifiedBots($verifiedBots)
  {
    $this->verifiedBots = $verifiedBots;
  }
  
  public function getVerifiedBots()
  {
    return $this->verifiedBots;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1RiskAnalysis::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1RiskAnalysis');
