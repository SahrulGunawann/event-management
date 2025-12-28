<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListSecurityIncidentsResponse extends \Google\Collection
{
  protected $collection_key = 'securityIncidents';
  
  public $nextPageToken;
  protected $securityIncidentsType = GoogleCloudApigeeV1SecurityIncident::class;
  protected $securityIncidentsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSecurityIncidents($securityIncidents)
  {
    $this->securityIncidents = $securityIncidents;
  }
  
  public function getSecurityIncidents()
  {
    return $this->securityIncidents;
  }
}


class_alias(GoogleCloudApigeeV1ListSecurityIncidentsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListSecurityIncidentsResponse');
