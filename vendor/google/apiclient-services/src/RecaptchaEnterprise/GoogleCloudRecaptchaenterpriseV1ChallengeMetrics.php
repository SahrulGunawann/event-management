<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1ChallengeMetrics extends \Google\Model
{
  
  public $failedCount;
  
  public $nocaptchaCount;
  
  public $pageloadCount;
  
  public $passedCount;

  
  public function setFailedCount($failedCount)
  {
    $this->failedCount = $failedCount;
  }
  
  public function getFailedCount()
  {
    return $this->failedCount;
  }
  
  public function setNocaptchaCount($nocaptchaCount)
  {
    $this->nocaptchaCount = $nocaptchaCount;
  }
  
  public function getNocaptchaCount()
  {
    return $this->nocaptchaCount;
  }
  
  public function setPageloadCount($pageloadCount)
  {
    $this->pageloadCount = $pageloadCount;
  }
  
  public function getPageloadCount()
  {
    return $this->pageloadCount;
  }
  
  public function setPassedCount($passedCount)
  {
    $this->passedCount = $passedCount;
  }
  
  public function getPassedCount()
  {
    return $this->passedCount;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1ChallengeMetrics::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1ChallengeMetrics');
