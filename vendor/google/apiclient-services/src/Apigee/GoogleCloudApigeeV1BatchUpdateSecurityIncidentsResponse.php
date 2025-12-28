<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1BatchUpdateSecurityIncidentsResponse extends \Google\Collection
{
  protected $collection_key = 'securityIncidents';
  protected $securityIncidentsType = GoogleCloudApigeeV1SecurityIncident::class;
  protected $securityIncidentsDataType = 'array';

  
  public function setSecurityIncidents($securityIncidents)
  {
    $this->securityIncidents = $securityIncidents;
  }
  
  public function getSecurityIncidents()
  {
    return $this->securityIncidents;
  }
}


class_alias(GoogleCloudApigeeV1BatchUpdateSecurityIncidentsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1BatchUpdateSecurityIncidentsResponse');
