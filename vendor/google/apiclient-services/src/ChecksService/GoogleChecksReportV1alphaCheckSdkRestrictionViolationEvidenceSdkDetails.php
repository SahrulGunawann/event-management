<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaCheckSdkRestrictionViolationEvidenceSdkDetails extends \Google\Model
{
  protected $sdkType = GoogleChecksReportV1alphaSdk::class;
  protected $sdkDataType = '';

  
  public function setSdk(GoogleChecksReportV1alphaSdk $sdk)
  {
    $this->sdk = $sdk;
  }
  
  public function getSdk()
  {
    return $this->sdk;
  }
}


class_alias(GoogleChecksReportV1alphaCheckSdkRestrictionViolationEvidenceSdkDetails::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaCheckSdkRestrictionViolationEvidenceSdkDetails');
