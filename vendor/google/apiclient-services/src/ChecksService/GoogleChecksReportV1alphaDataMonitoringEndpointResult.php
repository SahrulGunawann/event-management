<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaDataMonitoringEndpointResult extends \Google\Model
{
  protected $endpointType = GoogleChecksReportV1alphaEndpoint::class;
  protected $endpointDataType = '';
  
  public $hitCount;
  protected $metadataType = GoogleChecksReportV1alphaDataMonitoringResultMetadata::class;
  protected $metadataDataType = '';

  
  public function setEndpoint(GoogleChecksReportV1alphaEndpoint $endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setHitCount($hitCount)
  {
    $this->hitCount = $hitCount;
  }
  
  public function getHitCount()
  {
    return $this->hitCount;
  }
  
  public function setMetadata(GoogleChecksReportV1alphaDataMonitoringResultMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(GoogleChecksReportV1alphaDataMonitoringEndpointResult::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaDataMonitoringEndpointResult');
