<?php


namespace Google\Service\Compute;

class SecurityPolicyRuleHttpHeaderAction extends \Google\Collection
{
  protected $collection_key = 'requestHeadersToAdds';
  protected $requestHeadersToAddsType = SecurityPolicyRuleHttpHeaderActionHttpHeaderOption::class;
  protected $requestHeadersToAddsDataType = 'array';

  
  public function setRequestHeadersToAdds($requestHeadersToAdds)
  {
    $this->requestHeadersToAdds = $requestHeadersToAdds;
  }
  
  public function getRequestHeadersToAdds()
  {
    return $this->requestHeadersToAdds;
  }
}


class_alias(SecurityPolicyRuleHttpHeaderAction::class, 'Google_Service_Compute_SecurityPolicyRuleHttpHeaderAction');
