<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaDataTypePrivacyPolicyTextEvidence extends \Google\Model
{
  protected $policyFragmentType = GoogleChecksReportV1alphaPolicyFragment::class;
  protected $policyFragmentDataType = '';

  
  public function setPolicyFragment(GoogleChecksReportV1alphaPolicyFragment $policyFragment)
  {
    $this->policyFragment = $policyFragment;
  }
  
  public function getPolicyFragment()
  {
    return $this->policyFragment;
  }
}


class_alias(GoogleChecksReportV1alphaDataTypePrivacyPolicyTextEvidence::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaDataTypePrivacyPolicyTextEvidence');
