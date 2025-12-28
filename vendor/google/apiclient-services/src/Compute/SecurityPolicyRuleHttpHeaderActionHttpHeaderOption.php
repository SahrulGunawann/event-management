<?php


namespace Google\Service\Compute;

class SecurityPolicyRuleHttpHeaderActionHttpHeaderOption extends \Google\Model
{
  
  public $headerName;
  
  public $headerValue;

  
  public function setHeaderName($headerName)
  {
    $this->headerName = $headerName;
  }
  
  public function getHeaderName()
  {
    return $this->headerName;
  }
  
  public function setHeaderValue($headerValue)
  {
    $this->headerValue = $headerValue;
  }
  
  public function getHeaderValue()
  {
    return $this->headerValue;
  }
}


class_alias(SecurityPolicyRuleHttpHeaderActionHttpHeaderOption::class, 'Google_Service_Compute_SecurityPolicyRuleHttpHeaderActionHttpHeaderOption');
