<?php


namespace Google\Service\OSConfig;

class GoogleCloudOsconfigV2OrchestratedResource extends \Google\Model
{
  
  public $id;
  protected $osPolicyAssignmentV1PayloadType = OSPolicyAssignment::class;
  protected $osPolicyAssignmentV1PayloadDataType = '';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setOsPolicyAssignmentV1Payload(OSPolicyAssignment $osPolicyAssignmentV1Payload)
  {
    $this->osPolicyAssignmentV1Payload = $osPolicyAssignmentV1Payload;
  }
  
  public function getOsPolicyAssignmentV1Payload()
  {
    return $this->osPolicyAssignmentV1Payload;
  }
}


class_alias(GoogleCloudOsconfigV2OrchestratedResource::class, 'Google_Service_OSConfig_GoogleCloudOsconfigV2OrchestratedResource');
