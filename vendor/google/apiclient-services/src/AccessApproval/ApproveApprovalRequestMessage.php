<?php


namespace Google\Service\AccessApproval;

class ApproveApprovalRequestMessage extends \Google\Model
{
  
  public $expireTime;

  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
}


class_alias(ApproveApprovalRequestMessage::class, 'Google_Service_AccessApproval_ApproveApprovalRequestMessage');
