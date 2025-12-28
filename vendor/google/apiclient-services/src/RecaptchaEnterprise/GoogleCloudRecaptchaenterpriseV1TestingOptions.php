<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1TestingOptions extends \Google\Model
{
  
  public const TESTING_CHALLENGE_TESTING_CHALLENGE_UNSPECIFIED = 'TESTING_CHALLENGE_UNSPECIFIED';
  
  public const TESTING_CHALLENGE_NOCAPTCHA = 'NOCAPTCHA';
  
  public const TESTING_CHALLENGE_UNSOLVABLE_CHALLENGE = 'UNSOLVABLE_CHALLENGE';
  
  public $testingChallenge;
  
  public $testingScore;

  
  public function setTestingChallenge($testingChallenge)
  {
    $this->testingChallenge = $testingChallenge;
  }
  
  public function getTestingChallenge()
  {
    return $this->testingChallenge;
  }
  
  public function setTestingScore($testingScore)
  {
    $this->testingScore = $testingScore;
  }
  
  public function getTestingScore()
  {
    return $this->testingScore;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1TestingOptions::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1TestingOptions');
