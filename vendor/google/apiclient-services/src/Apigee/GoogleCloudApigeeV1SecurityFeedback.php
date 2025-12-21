<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityFeedback extends \Google\Collection
{
  
  public const FEEDBACK_TYPE_FEEDBACK_TYPE_UNSPECIFIED = 'FEEDBACK_TYPE_UNSPECIFIED';
  
  public const FEEDBACK_TYPE_EXCLUDED_DETECTION = 'EXCLUDED_DETECTION';
  
  public const REASON_REASON_UNSPECIFIED = 'REASON_UNSPECIFIED';
  
  public const REASON_INTERNAL_SYSTEM = 'INTERNAL_SYSTEM';
  
  public const REASON_NON_RISK_CLIENT = 'NON_RISK_CLIENT';
  
  public const REASON_NAT = 'NAT';
  
  public const REASON_PENETRATION_TEST = 'PENETRATION_TEST';
  
  public const REASON_OTHER = 'OTHER';
  protected $collection_key = 'feedbackContexts';
  
  public $comment;
  
  public $createTime;
  
  public $displayName;
  protected $feedbackContextsType = GoogleCloudApigeeV1SecurityFeedbackFeedbackContext::class;
  protected $feedbackContextsDataType = 'array';
  
  public $feedbackType;
  
  public $name;
  
  public $reason;
  
  public $updateTime;

  
  public function setComment($comment)
  {
    $this->comment = $comment;
  }
  
  public function getComment()
  {
    return $this->comment;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFeedbackContexts($feedbackContexts)
  {
    $this->feedbackContexts = $feedbackContexts;
  }
  
  public function getFeedbackContexts()
  {
    return $this->feedbackContexts;
  }
  
  public function setFeedbackType($feedbackType)
  {
    $this->feedbackType = $feedbackType;
  }
  
  public function getFeedbackType()
  {
    return $this->feedbackType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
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


class_alias(GoogleCloudApigeeV1SecurityFeedback::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityFeedback');
