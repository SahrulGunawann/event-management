<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaCheckSdkEvidence extends \Google\Model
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


class_alias(GoogleChecksReportV1alphaCheckSdkEvidence::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaCheckSdkEvidence');
