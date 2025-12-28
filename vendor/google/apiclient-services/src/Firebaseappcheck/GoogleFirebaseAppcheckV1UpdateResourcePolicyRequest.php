<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1UpdateResourcePolicyRequest extends \Google\Model
{
  protected $resourcePolicyType = GoogleFirebaseAppcheckV1ResourcePolicy::class;
  protected $resourcePolicyDataType = '';
  
  public $updateMask;

  
  public function setResourcePolicy(GoogleFirebaseAppcheckV1ResourcePolicy $resourcePolicy)
  {
    $this->resourcePolicy = $resourcePolicy;
  }
  
  public function getResourcePolicy()
  {
    return $this->resourcePolicy;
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


class_alias(GoogleFirebaseAppcheckV1UpdateResourcePolicyRequest::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1UpdateResourcePolicyRequest');
