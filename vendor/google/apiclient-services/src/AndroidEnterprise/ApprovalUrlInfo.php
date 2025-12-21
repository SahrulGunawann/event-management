<?php


namespace Google\Service\AndroidEnterprise;

class ApprovalUrlInfo extends \Google\Model
{
  
  public $approvalUrl;

  
  public function setApprovalUrl($approvalUrl)
  {
    $this->approvalUrl = $approvalUrl;
  }
  
  public function getApprovalUrl()
  {
    return $this->approvalUrl;
  }
}


class_alias(ApprovalUrlInfo::class, 'Google_Service_AndroidEnterprise_ApprovalUrlInfo');
