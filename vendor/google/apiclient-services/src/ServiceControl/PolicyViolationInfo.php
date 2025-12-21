<?php


namespace Google\Service\ServiceControl;

class PolicyViolationInfo extends \Google\Model
{
  protected $orgPolicyViolationInfoType = OrgPolicyViolationInfo::class;
  protected $orgPolicyViolationInfoDataType = '';

  
  public function setOrgPolicyViolationInfo(OrgPolicyViolationInfo $orgPolicyViolationInfo)
  {
    $this->orgPolicyViolationInfo = $orgPolicyViolationInfo;
  }
  
  public function getOrgPolicyViolationInfo()
  {
    return $this->orgPolicyViolationInfo;
  }
}


class_alias(PolicyViolationInfo::class, 'Google_Service_ServiceControl_PolicyViolationInfo');
