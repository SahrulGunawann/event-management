<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaCheckSdkRestrictionViolationEvidence extends \Google\Collection
{
  protected $collection_key = 'sdkDetails';
  protected $sdkDetailsType = GoogleChecksReportV1alphaCheckSdkRestrictionViolationEvidenceSdkDetails::class;
  protected $sdkDetailsDataType = 'array';

  
  public function setSdkDetails($sdkDetails)
  {
    $this->sdkDetails = $sdkDetails;
  }
  
  public function getSdkDetails()
  {
    return $this->sdkDetails;
  }
}


class_alias(GoogleChecksReportV1alphaCheckSdkRestrictionViolationEvidence::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaCheckSdkRestrictionViolationEvidence');
