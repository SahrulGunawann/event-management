<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaCheckEndpointEvidence extends \Google\Model
{
  protected $endpointType = GoogleChecksReportV1alphaEndpoint::class;
  protected $endpointDataType = '';

  
  public function setEndpoint(GoogleChecksReportV1alphaEndpoint $endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
}


class_alias(GoogleChecksReportV1alphaCheckEndpointEvidence::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaCheckEndpointEvidence');
