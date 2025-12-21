<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1UpdateDetails extends \Google\Model
{
  protected $orgPolicyUpdateType = GoogleCloudAssuredworkloadsV1OrgPolicyUpdate::class;
  protected $orgPolicyUpdateDataType = '';

  
  public function setOrgPolicyUpdate(GoogleCloudAssuredworkloadsV1OrgPolicyUpdate $orgPolicyUpdate)
  {
    $this->orgPolicyUpdate = $orgPolicyUpdate;
  }
  
  public function getOrgPolicyUpdate()
  {
    return $this->orgPolicyUpdate;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1UpdateDetails::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1UpdateDetails');
