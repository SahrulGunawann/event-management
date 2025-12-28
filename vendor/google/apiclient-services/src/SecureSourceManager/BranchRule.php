<?php


namespace Google\Service\SecureSourceManager;

class BranchRule extends \Google\Collection
{
  protected $collection_key = 'requiredStatusChecks';
  
  public $allowStaleReviews;
  
  public $annotations;
  
  public $createTime;
  
  public $disabled;
  
  public $etag;
  
  public $includePattern;
  
  public $minimumApprovalsCount;
  
  public $minimumReviewsCount;
  
  public $name;
  
  public $requireCommentsResolved;
  
  public $requireLinearHistory;
  
  public $requirePullRequest;
  protected $requiredStatusChecksType = Check::class;
  protected $requiredStatusChecksDataType = 'array';
  
  public $uid;
  
  public $updateTime;

  
  public function setAllowStaleReviews($allowStaleReviews)
  {
    $this->allowStaleReviews = $allowStaleReviews;
  }
  
  public function getAllowStaleReviews()
  {
    return $this->allowStaleReviews;
  }
  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setIncludePattern($includePattern)
  {
    $this->includePattern = $includePattern;
  }
  
  public function getIncludePattern()
  {
    return $this->includePattern;
  }
  
  public function setMinimumApprovalsCount($minimumApprovalsCount)
  {
    $this->minimumApprovalsCount = $minimumApprovalsCount;
  }
  
  public function getMinimumApprovalsCount()
  {
    return $this->minimumApprovalsCount;
  }
  
  public function setMinimumReviewsCount($minimumReviewsCount)
  {
    $this->minimumReviewsCount = $minimumReviewsCount;
  }
  
  public function getMinimumReviewsCount()
  {
    return $this->minimumReviewsCount;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRequireCommentsResolved($requireCommentsResolved)
  {
    $this->requireCommentsResolved = $requireCommentsResolved;
  }
  
  public function getRequireCommentsResolved()
  {
    return $this->requireCommentsResolved;
  }
  
  public function setRequireLinearHistory($requireLinearHistory)
  {
    $this->requireLinearHistory = $requireLinearHistory;
  }
  
  public function getRequireLinearHistory()
  {
    return $this->requireLinearHistory;
  }
  
  public function setRequirePullRequest($requirePullRequest)
  {
    $this->requirePullRequest = $requirePullRequest;
  }
  
  public function getRequirePullRequest()
  {
    return $this->requirePullRequest;
  }
  
  public function setRequiredStatusChecks($requiredStatusChecks)
  {
    $this->requiredStatusChecks = $requiredStatusChecks;
  }
  
  public function getRequiredStatusChecks()
  {
    return $this->requiredStatusChecks;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(BranchRule::class, 'Google_Service_SecureSourceManager_BranchRule');
