<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaDataMonitoringSdkResult extends \Google\Model
{
  protected $metadataType = GoogleChecksReportV1alphaDataMonitoringResultMetadata::class;
  protected $metadataDataType = '';
  protected $sdkType = GoogleChecksReportV1alphaSdk::class;
  protected $sdkDataType = '';

  
  public function setMetadata(GoogleChecksReportV1alphaDataMonitoringResultMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setSdk(GoogleChecksReportV1alphaSdk $sdk)
  {
    $this->sdk = $sdk;
  }
  
  public function getSdk()
  {
    return $this->sdk;
  }
}


class_alias(GoogleChecksReportV1alphaDataMonitoringSdkResult::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaDataMonitoringSdkResult');
