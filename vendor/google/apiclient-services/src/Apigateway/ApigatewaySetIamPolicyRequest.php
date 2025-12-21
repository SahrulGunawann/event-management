<?php


namespace Google\Service\Apigateway;

class ApigatewaySetIamPolicyRequest extends \Google\Model
{
  protected $policyType = ApigatewayPolicy::class;
  protected $policyDataType = '';
  
  public $updateMask;

  
  public function setPolicy(ApigatewayPolicy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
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


class_alias(ApigatewaySetIamPolicyRequest::class, 'Google_Service_Apigateway_ApigatewaySetIamPolicyRequest');
