<?php


namespace Google\Service\Walletobjects;

class PassConstraints extends \Google\Collection
{
  
  public const SCREENSHOT_ELIGIBILITY_SCREENSHOT_ELIGIBILITY_UNSPECIFIED = 'SCREENSHOT_ELIGIBILITY_UNSPECIFIED';
  
  public const SCREENSHOT_ELIGIBILITY_ELIGIBLE = 'ELIGIBLE';
  
  public const SCREENSHOT_ELIGIBILITY_INELIGIBLE = 'INELIGIBLE';
  protected $collection_key = 'nfcConstraint';
  
  public $nfcConstraint;
  
  public $screenshotEligibility;

  
  public function setNfcConstraint($nfcConstraint)
  {
    $this->nfcConstraint = $nfcConstraint;
  }
  
  public function getNfcConstraint()
  {
    return $this->nfcConstraint;
  }
  
  public function setScreenshotEligibility($screenshotEligibility)
  {
    $this->screenshotEligibility = $screenshotEligibility;
  }
  
  public function getScreenshotEligibility()
  {
    return $this->screenshotEligibility;
  }
}


class_alias(PassConstraints::class, 'Google_Service_Walletobjects_PassConstraints');
