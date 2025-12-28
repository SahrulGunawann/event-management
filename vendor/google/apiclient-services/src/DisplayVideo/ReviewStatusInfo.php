<?php


namespace Google\Service\DisplayVideo;

class ReviewStatusInfo extends \Google\Collection
{
  
  public const APPROVAL_STATUS_APPROVAL_STATUS_UNSPECIFIED = 'APPROVAL_STATUS_UNSPECIFIED';
  
  public const APPROVAL_STATUS_APPROVAL_STATUS_PENDING_NOT_SERVABLE = 'APPROVAL_STATUS_PENDING_NOT_SERVABLE';
  
  public const APPROVAL_STATUS_APPROVAL_STATUS_PENDING_SERVABLE = 'APPROVAL_STATUS_PENDING_SERVABLE';
  
  public const APPROVAL_STATUS_APPROVAL_STATUS_APPROVED_SERVABLE = 'APPROVAL_STATUS_APPROVED_SERVABLE';
  
  public const APPROVAL_STATUS_APPROVAL_STATUS_REJECTED_NOT_SERVABLE = 'APPROVAL_STATUS_REJECTED_NOT_SERVABLE';
  
  public const CONTENT_AND_POLICY_REVIEW_STATUS_REVIEW_STATUS_UNSPECIFIED = 'REVIEW_STATUS_UNSPECIFIED';
  
  public const CONTENT_AND_POLICY_REVIEW_STATUS_REVIEW_STATUS_APPROVED = 'REVIEW_STATUS_APPROVED';
  
  public const CONTENT_AND_POLICY_REVIEW_STATUS_REVIEW_STATUS_REJECTED = 'REVIEW_STATUS_REJECTED';
  
  public const CONTENT_AND_POLICY_REVIEW_STATUS_REVIEW_STATUS_PENDING = 'REVIEW_STATUS_PENDING';
  
  public const CREATIVE_AND_LANDING_PAGE_REVIEW_STATUS_REVIEW_STATUS_UNSPECIFIED = 'REVIEW_STATUS_UNSPECIFIED';
  
  public const CREATIVE_AND_LANDING_PAGE_REVIEW_STATUS_REVIEW_STATUS_APPROVED = 'REVIEW_STATUS_APPROVED';
  
  public const CREATIVE_AND_LANDING_PAGE_REVIEW_STATUS_REVIEW_STATUS_REJECTED = 'REVIEW_STATUS_REJECTED';
  
  public const CREATIVE_AND_LANDING_PAGE_REVIEW_STATUS_REVIEW_STATUS_PENDING = 'REVIEW_STATUS_PENDING';
  protected $collection_key = 'exchangeReviewStatuses';
  
  public $approvalStatus;
  
  public $contentAndPolicyReviewStatus;
  
  public $creativeAndLandingPageReviewStatus;
  protected $exchangeReviewStatusesType = ExchangeReviewStatus::class;
  protected $exchangeReviewStatusesDataType = 'array';

  
  public function setApprovalStatus($approvalStatus)
  {
    $this->approvalStatus = $approvalStatus;
  }
  
  public function getApprovalStatus()
  {
    return $this->approvalStatus;
  }
  
  public function setContentAndPolicyReviewStatus($contentAndPolicyReviewStatus)
  {
    $this->contentAndPolicyReviewStatus = $contentAndPolicyReviewStatus;
  }
  
  public function getContentAndPolicyReviewStatus()
  {
    return $this->contentAndPolicyReviewStatus;
  }
  
  public function setCreativeAndLandingPageReviewStatus($creativeAndLandingPageReviewStatus)
  {
    $this->creativeAndLandingPageReviewStatus = $creativeAndLandingPageReviewStatus;
  }
  
  public function getCreativeAndLandingPageReviewStatus()
  {
    return $this->creativeAndLandingPageReviewStatus;
  }
  
  public function setExchangeReviewStatuses($exchangeReviewStatuses)
  {
    $this->exchangeReviewStatuses = $exchangeReviewStatuses;
  }
  
  public function getExchangeReviewStatuses()
  {
    return $this->exchangeReviewStatuses;
  }
}


class_alias(ReviewStatusInfo::class, 'Google_Service_DisplayVideo_ReviewStatusInfo');
