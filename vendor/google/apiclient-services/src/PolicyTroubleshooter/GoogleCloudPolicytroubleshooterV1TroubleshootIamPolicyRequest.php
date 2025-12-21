<?php


namespace Google\Service\PolicyTroubleshooter;

class GoogleCloudPolicytroubleshooterV1TroubleshootIamPolicyRequest extends \Google\Model
{
  protected $accessTupleType = GoogleCloudPolicytroubleshooterV1AccessTuple::class;
  protected $accessTupleDataType = '';

  
  public function setAccessTuple(GoogleCloudPolicytroubleshooterV1AccessTuple $accessTuple)
  {
    $this->accessTuple = $accessTuple;
  }
  
  public function getAccessTuple()
  {
    return $this->accessTuple;
  }
}


class_alias(GoogleCloudPolicytroubleshooterV1TroubleshootIamPolicyRequest::class, 'Google_Service_PolicyTroubleshooter_GoogleCloudPolicytroubleshooterV1TroubleshootIamPolicyRequest');
