<?php


namespace Google\Service\ShoppingContent;

class FreeListingsProgramStatusRegionStatus extends \Google\Collection
{
  
  public const ELIGIBILITY_STATUS_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const ELIGIBILITY_STATUS_APPROVED = 'APPROVED';
  
  public const ELIGIBILITY_STATUS_DISAPPROVED = 'DISAPPROVED';
  
  public const ELIGIBILITY_STATUS_WARNING = 'WARNING';
  
  public const ELIGIBILITY_STATUS_UNDER_REVIEW = 'UNDER_REVIEW';
  
  public const ELIGIBILITY_STATUS_PENDING_REVIEW = 'PENDING_REVIEW';
  
  public const ELIGIBILITY_STATUS_ONBOARDING = 'ONBOARDING';
  
  public const REVIEW_ELIGIBILITY_STATUS_REVIEW_ELIGIBILITY_UNSPECIFIED = 'REVIEW_ELIGIBILITY_UNSPECIFIED';
  
  public const REVIEW_ELIGIBILITY_STATUS_ELIGIBLE = 'ELIGIBLE';
  
  public const REVIEW_ELIGIBILITY_STATUS_INELIGIBLE = 'INELIGIBLE';
  
  public const REVIEW_INELIGIBILITY_REASON_REVIEW_INELIGIBILITY_REASON_UNSPECIFIED = 'REVIEW_INELIGIBILITY_REASON_UNSPECIFIED';
  
  public const REVIEW_INELIGIBILITY_REASON_ONBOARDING_ISSUES = 'ONBOARDING_ISSUES';
  
  public const REVIEW_INELIGIBILITY_REASON_NOT_ENOUGH_OFFERS = 'NOT_ENOUGH_OFFERS';
  
  public const REVIEW_INELIGIBILITY_REASON_IN_COOLDOWN_PERIOD = 'IN_COOLDOWN_PERIOD';
  
  public const REVIEW_INELIGIBILITY_REASON_ALREADY_UNDER_REVIEW = 'ALREADY_UNDER_REVIEW';
  
  public const REVIEW_INELIGIBILITY_REASON_NO_REVIEW_REQUIRED = 'NO_REVIEW_REQUIRED';
  
  public const REVIEW_INELIGIBILITY_REASON_WILL_BE_REVIEWED_AUTOMATICALLY = 'WILL_BE_REVIEWED_AUTOMATICALLY';
  
  public const REVIEW_INELIGIBILITY_REASON_IS_RETIRED = 'IS_RETIRED';
  
  public const REVIEW_INELIGIBILITY_REASON_ALREADY_REVIEWED = 'ALREADY_REVIEWED';
  protected $collection_key = 'reviewIssues';
  
  public $disapprovalDate;
  
  public $eligibilityStatus;
  
  public $onboardingIssues;
  
  public $regionCodes;
  
  public $reviewEligibilityStatus;
  
  public $reviewIneligibilityReason;
  
  public $reviewIneligibilityReasonDescription;
  protected $reviewIneligibilityReasonDetailsType = FreeListingsProgramStatusReviewIneligibilityReasonDetails::class;
  protected $reviewIneligibilityReasonDetailsDataType = '';
  
  public $reviewIssues;

  
  public function setDisapprovalDate($disapprovalDate)
  {
    $this->disapprovalDate = $disapprovalDate;
  }
  
  public function getDisapprovalDate()
  {
    return $this->disapprovalDate;
  }
  
  public function setEligibilityStatus($eligibilityStatus)
  {
    $this->eligibilityStatus = $eligibilityStatus;
  }
  
  public function getEligibilityStatus()
  {
    return $this->eligibilityStatus;
  }
  
  public function setOnboardingIssues($onboardingIssues)
  {
    $this->onboardingIssues = $onboardingIssues;
  }
  
  public function getOnboardingIssues()
  {
    return $this->onboardingIssues;
  }
  
  public function setRegionCodes($regionCodes)
  {
    $this->regionCodes = $regionCodes;
  }
  
  public function getRegionCodes()
  {
    return $this->regionCodes;
  }
  
  public function setReviewEligibilityStatus($reviewEligibilityStatus)
  {
    $this->reviewEligibilityStatus = $reviewEligibilityStatus;
  }
  
  public function getReviewEligibilityStatus()
  {
    return $this->reviewEligibilityStatus;
  }
  
  public function setReviewIneligibilityReason($reviewIneligibilityReason)
  {
    $this->reviewIneligibilityReason = $reviewIneligibilityReason;
  }
  
  public function getReviewIneligibilityReason()
  {
    return $this->reviewIneligibilityReason;
  }
  
  public function setReviewIneligibilityReasonDescription($reviewIneligibilityReasonDescription)
  {
    $this->reviewIneligibilityReasonDescription = $reviewIneligibilityReasonDescription;
  }
  
  public function getReviewIneligibilityReasonDescription()
  {
    return $this->reviewIneligibilityReasonDescription;
  }
  
  public function setReviewIneligibilityReasonDetails(FreeListingsProgramStatusReviewIneligibilityReasonDetails $reviewIneligibilityReasonDetails)
  {
    $this->reviewIneligibilityReasonDetails = $reviewIneligibilityReasonDetails;
  }
  
  public function getReviewIneligibilityReasonDetails()
  {
    return $this->reviewIneligibilityReasonDetails;
  }
  
  public function setReviewIssues($reviewIssues)
  {
    $this->reviewIssues = $reviewIssues;
  }
  
  public function getReviewIssues()
  {
    return $this->reviewIssues;
  }
}


class_alias(FreeListingsProgramStatusRegionStatus::class, 'Google_Service_ShoppingContent_FreeListingsProgramStatusRegionStatus');
