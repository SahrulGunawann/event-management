<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1BatchUpdateSecurityIncidentsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = GoogleCloudApigeeV1UpdateSecurityIncidentRequest::class;
  protected $requestsDataType = 'array';

  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
}


class_alias(GoogleCloudApigeeV1BatchUpdateSecurityIncidentsRequest::class, 'Google_Service_Apigee_GoogleCloudApigeeV1BatchUpdateSecurityIncidentsRequest');
