<?php


namespace Google\Service\CloudBuild;

class ApprovalResult extends \Google\Model
{
  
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


class_alias(ApprovalResult::class, 'Google_Service_CloudBuild_ApprovalResult');
