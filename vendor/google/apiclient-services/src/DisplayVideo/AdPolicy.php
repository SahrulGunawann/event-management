<?php


namespace Google\Service\DisplayVideo;

class AdPolicy extends \Google\Collection
{
  
  public const AD_POLICY_APPROVAL_STATUS_AD_POLICY_APPROVAL_STATUS_UNKNOWN = 'AD_POLICY_APPROVAL_STATUS_UNKNOWN';
  
  public const AD_POLICY_APPROVAL_STATUS_DISAPPROVED = 'DISAPPROVED';
  
  public const AD_POLICY_APPROVAL_STATUS_APPROVED_LIMITED = 'APPROVED_LIMITED';
  
  public const AD_POLICY_APPROVAL_STATUS_APPROVED = 'APPROVED';
  
  public const AD_POLICY_APPROVAL_STATUS_AREA_OF_INTEREST_ONLY = 'AREA_OF_INTEREST_ONLY';
  
  public const AD_POLICY_REVIEW_STATUS_AD_POLICY_REVIEW_STATUS_UNKNOWN = 'AD_POLICY_REVIEW_STATUS_UNKNOWN';
  
  public const AD_POLICY_REVIEW_STATUS_REVIEW_IN_PROGRESS = 'REVIEW_IN_PROGRESS';
  
  public const AD_POLICY_REVIEW_STATUS_REVIEWED = 'REVIEWED';
  
  public const AD_POLICY_REVIEW_STATUS_UNDER_APPEAL = 'UNDER_APPEAL';
  
  public const AD_POLICY_REVIEW_STATUS_ELIGIBLE_MAY_SERVE = 'ELIGIBLE_MAY_SERVE';
  protected $collection_key = 'adPolicyTopicEntry';
  
  public $adPolicyApprovalStatus;
  
  public $adPolicyReviewStatus;
  protected $adPolicyTopicEntryType = AdPolicyTopicEntry::class;
  protected $adPolicyTopicEntryDataType = 'array';

  
  public function setAdPolicyApprovalStatus($adPolicyApprovalStatus)
  {
    $this->adPolicyApprovalStatus = $adPolicyApprovalStatus;
  }
  
  public function getAdPolicyApprovalStatus()
  {
    return $this->adPolicyApprovalStatus;
  }
  
  public function setAdPolicyReviewStatus($adPolicyReviewStatus)
  {
    $this->adPolicyReviewStatus = $adPolicyReviewStatus;
  }
  
  public function getAdPolicyReviewStatus()
  {
    return $this->adPolicyReviewStatus;
  }
  
  public function setAdPolicyTopicEntry($adPolicyTopicEntry)
  {
    $this->adPolicyTopicEntry = $adPolicyTopicEntry;
  }
  
  public function getAdPolicyTopicEntry()
  {
    return $this->adPolicyTopicEntry;
  }
}


class_alias(AdPolicy::class, 'Google_Service_DisplayVideo_AdPolicy');
