<?php


namespace Google\Service\AccessApproval;

class ApproveDecision extends \Google\Model
{
  
  public $approveTime;
  
  public $autoApproved;
  
  public $expireTime;
  
  public $invalidateTime;
  
  public $policyApproved;
  protected $signatureInfoType = SignatureInfo::class;
  protected $signatureInfoDataType = '';

  
  public function setApproveTime($approveTime)
  {
    $this->approveTime = $approveTime;
  }
  
  public function getApproveTime()
  {
    return $this->approveTime;
  }
  
  public function setAutoApproved($autoApproved)
  {
    $this->autoApproved = $autoApproved;
  }
  
  public function getAutoApproved()
  {
    return $this->autoApproved;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setInvalidateTime($invalidateTime)
  {
    $this->invalidateTime = $invalidateTime;
  }
  
  public function getInvalidateTime()
  {
    return $this->invalidateTime;
  }
  
  public function setPolicyApproved($policyApproved)
  {
    $this->policyApproved = $policyApproved;
  }
  
  public function getPolicyApproved()
  {
    return $this->policyApproved;
  }
  
  public function setSignatureInfo(SignatureInfo $signatureInfo)
  {
    $this->signatureInfo = $signatureInfo;
  }
  
  public function getSignatureInfo()
  {
    return $this->signatureInfo;
  }
}


class_alias(ApproveDecision::class, 'Google_Service_AccessApproval_ApproveDecision');
