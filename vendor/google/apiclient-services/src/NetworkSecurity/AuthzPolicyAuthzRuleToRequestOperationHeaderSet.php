<?php


namespace Google\Service\NetworkSecurity;

class AuthzPolicyAuthzRuleToRequestOperationHeaderSet extends \Google\Collection
{
  protected $collection_key = 'headers';
  protected $headersType = AuthzPolicyAuthzRuleHeaderMatch::class;
  protected $headersDataType = 'array';

  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
}


class_alias(AuthzPolicyAuthzRuleToRequestOperationHeaderSet::class, 'Google_Service_NetworkSecurity_AuthzPolicyAuthzRuleToRequestOperationHeaderSet');
