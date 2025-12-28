<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaCheckSdkIssueEvidence extends \Google\Model
{
  protected $sdkType = GoogleChecksReportV1alphaSdk::class;
  protected $sdkDataType = '';
  
  public $sdkVersion;

  
  public function setSdk(GoogleChecksReportV1alphaSdk $sdk)
  {
    $this->sdk = $sdk;
  }
  
  public function getSdk()
  {
    return $this->sdk;
  }
  
  public function setSdkVersion($sdkVersion)
  {
    $this->sdkVersion = $sdkVersion;
  }
  
  public function getSdkVersion()
  {
    return $this->sdkVersion;
  }
}


class_alias(GoogleChecksReportV1alphaCheckSdkIssueEvidence::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaCheckSdkIssueEvidence');
