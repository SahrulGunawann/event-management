<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaCheckEndpointRestrictionViolationEvidence extends \Google\Collection
{
  protected $collection_key = 'endpointDetails';
  protected $endpointDetailsType = GoogleChecksReportV1alphaCheckEndpointRestrictionViolationEvidenceEndpointDetails::class;
  protected $endpointDetailsDataType = 'array';

  
  public function setEndpointDetails($endpointDetails)
  {
    $this->endpointDetails = $endpointDetails;
  }
  
  public function getEndpointDetails()
  {
    return $this->endpointDetails;
  }
}


class_alias(GoogleChecksReportV1alphaCheckEndpointRestrictionViolationEvidence::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaCheckEndpointRestrictionViolationEvidence');
