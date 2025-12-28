<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1ApprovalResult extends \Google\Model
{
  
  public const DECISION_DECISION_UNSPECIFIED = 'DECISION_UNSPECIFIED';
  
  public const DECISION_APPROVED = 'APPROVED';
  
  public const DECISION_REJECTED = 'REJECTED';
  
  public $approvalTime;
  
  public $approverAccount;
  
  public $comment;
  
  public $decision;
  
  public $url;

  
  public function setApprovalTime($approvalTime)
  {
    $this->approvalTime = $approvalTime;
  }
  
  public function getApprovalTime()
  {
    return $this->approvalTime;
  }
  
  public function setApproverAccount($approverAccount)
  {
    $this->approverAccount = $approverAccount;
  }
  
  public function getApproverAccount()
  {
    return $this->approverAccount;
  }
  
  public function setComment($comment)
  {
    $this->comment = $comment;
  }
  
  public function getComment()
  {
    return $this->comment;
  }
  
  public function setDecision($decision)
  {
    $this->decision = $decision;
  }
  
  public function getDecision()
  {
    return $this->decision;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1ApprovalResult::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1ApprovalResult');
