<?php


namespace Google\Service\CloudBuild;

class ApproveBuildRequest extends \Google\Model
{
  protected $approvalResultType = ApprovalResult::class;
  protected $approvalResultDataType = '';

  
  public function setApprovalResult(ApprovalResult $approvalResult)
  {
    $this->approvalResult = $approvalResult;
  }
  
  public function getApprovalResult()
  {
    return $this->approvalResult;
  }
}


class_alias(ApproveBuildRequest::class, 'Google_Service_CloudBuild_ApproveBuildRequest');
