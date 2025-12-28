<?php


namespace Google\Service\Dns;

class ResponsePolicyRulesUpdateResponse extends \Google\Model
{
  protected $responsePolicyRuleType = ResponsePolicyRule::class;
  protected $responsePolicyRuleDataType = '';

  
  public function setResponsePolicyRule(ResponsePolicyRule $responsePolicyRule)
  {
    $this->responsePolicyRule = $responsePolicyRule;
  }
  
  public function getResponsePolicyRule()
  {
    return $this->responsePolicyRule;
  }
}


class_alias(ResponsePolicyRulesUpdateResponse::class, 'Google_Service_Dns_ResponsePolicyRulesUpdateResponse');
