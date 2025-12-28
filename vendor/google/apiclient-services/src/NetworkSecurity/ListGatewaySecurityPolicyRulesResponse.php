<?php


namespace Google\Service\NetworkSecurity;

class ListGatewaySecurityPolicyRulesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $gatewaySecurityPolicyRulesType = GatewaySecurityPolicyRule::class;
  protected $gatewaySecurityPolicyRulesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setGatewaySecurityPolicyRules($gatewaySecurityPolicyRules)
  {
    $this->gatewaySecurityPolicyRules = $gatewaySecurityPolicyRules;
  }
  
  public function getGatewaySecurityPolicyRules()
  {
    return $this->gatewaySecurityPolicyRules;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListGatewaySecurityPolicyRulesResponse::class, 'Google_Service_NetworkSecurity_ListGatewaySecurityPolicyRulesResponse');
