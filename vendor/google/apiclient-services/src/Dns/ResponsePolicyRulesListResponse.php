<?php


namespace Google\Service\Dns;

class ResponsePolicyRulesListResponse extends \Google\Collection
{
  protected $collection_key = 'responsePolicyRules';
  
  public $nextPageToken;
  protected $responsePolicyRulesType = ResponsePolicyRule::class;
  protected $responsePolicyRulesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResponsePolicyRules($responsePolicyRules)
  {
    $this->responsePolicyRules = $responsePolicyRules;
  }
  
  public function getResponsePolicyRules()
  {
    return $this->responsePolicyRules;
  }
}


class_alias(ResponsePolicyRulesListResponse::class, 'Google_Service_Dns_ResponsePolicyRulesListResponse');
