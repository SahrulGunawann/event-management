<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1UpdateSecurityIncidentRequest extends \Google\Model
{
  protected $securityIncidentType = GoogleCloudApigeeV1SecurityIncident::class;
  protected $securityIncidentDataType = '';
  
  public $updateMask;

  
  public function setSecurityIncident(GoogleCloudApigeeV1SecurityIncident $securityIncident)
  {
    $this->securityIncident = $securityIncident;
  }
  
  public function getSecurityIncident()
  {
    return $this->securityIncident;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GoogleCloudApigeeV1UpdateSecurityIncidentRequest::class, 'Google_Service_Apigee_GoogleCloudApigeeV1UpdateSecurityIncidentRequest');
