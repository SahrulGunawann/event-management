<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1ScoreDistribution extends \Google\Model
{
  
  public $scoreBuckets;

  
  public function setScoreBuckets($scoreBuckets)
  {
    $this->scoreBuckets = $scoreBuckets;
  }
  
  public function getScoreBuckets()
  {
    return $this->scoreBuckets;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1ScoreDistribution::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1ScoreDistribution');
