<?php


namespace Google\Service\Dns;

class ResponsePoliciesUpdateResponse extends \Google\Model
{
  protected $responsePolicyType = ResponsePolicy::class;
  protected $responsePolicyDataType = '';

  
  public function setResponsePolicy(ResponsePolicy $responsePolicy)
  {
    $this->responsePolicy = $responsePolicy;
  }
  
  public function getResponsePolicy()
  {
    return $this->responsePolicy;
  }
}


class_alias(ResponsePoliciesUpdateResponse::class, 'Google_Service_Dns_ResponsePoliciesUpdateResponse');
