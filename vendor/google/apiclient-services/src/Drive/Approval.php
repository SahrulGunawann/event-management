<?php


namespace Google\Service\Drive;

class Approval extends \Google\Collection
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATUS_APPROVED = 'APPROVED';
  
  public const STATUS_CANCELLED = 'CANCELLED';
  
  public const STATUS_DECLINED = 'DECLINED';
  protected $collection_key = 'reviewerResponses';
  
  public $approvalId;
  
  public $completeTime;
  
  public $createTime;
  
  public $dueTime;
  protected $initiatorType = User::class;
  protected $initiatorDataType = '';
  
  public $kind;
  
  public $modifyTime;
  protected $reviewerResponsesType = ReviewerResponse::class;
  protected $reviewerResponsesDataType = 'array';
  
  public $status;
  
  public $targetFileId;

  
  public function setApprovalId($approvalId)
  {
    $this->approvalId = $approvalId;
  }
  
  public function getApprovalId()
  {
    return $this->approvalId;
  }
  
  public function setCompleteTime($completeTime)
  {
    $this->completeTime = $completeTime;
  }
  
  public function getCompleteTime()
  {
    return $this->completeTime;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDueTime($dueTime)
  {
    $this->dueTime = $dueTime;
  }
  
  public function getDueTime()
  {
    return $this->dueTime;
  }
  
  public function setInitiator(User $initiator)
  {
    $this->initiator = $initiator;
  }
  
  public function getInitiator()
  {
    return $this->initiator;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setModifyTime($modifyTime)
  {
    $this->modifyTime = $modifyTime;
  }
  
  public function getModifyTime()
  {
    return $this->modifyTime;
  }
  
  public function setReviewerResponses($reviewerResponses)
  {
    $this->reviewerResponses = $reviewerResponses;
  }
  
  public function getReviewerResponses()
  {
    return $this->reviewerResponses;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTargetFileId($targetFileId)
  {
    $this->targetFileId = $targetFileId;
  }
  
  public function getTargetFileId()
  {
    return $this->targetFileId;
  }
}


class_alias(Approval::class, 'Google_Service_Drive_Approval');
