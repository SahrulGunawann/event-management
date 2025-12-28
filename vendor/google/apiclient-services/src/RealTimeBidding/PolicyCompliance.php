<?php


namespace Google\Service\RealTimeBidding;

class PolicyCompliance extends \Google\Collection
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_PENDING_REVIEW = 'PENDING_REVIEW';
  
  public const STATUS_DISAPPROVED = 'DISAPPROVED';
  
  public const STATUS_APPROVED = 'APPROVED';
  
  public const STATUS_CERTIFICATE_REQUIRED = 'CERTIFICATE_REQUIRED';
  protected $collection_key = 'topics';
  
  public $status;
  protected $topicsType = PolicyTopicEntry::class;
  protected $topicsDataType = 'array';

  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTopics($topics)
  {
    $this->topics = $topics;
  }
  
  public function getTopics()
  {
    return $this->topics;
  }
}


class_alias(PolicyCompliance::class, 'Google_Service_RealTimeBidding_PolicyCompliance');
