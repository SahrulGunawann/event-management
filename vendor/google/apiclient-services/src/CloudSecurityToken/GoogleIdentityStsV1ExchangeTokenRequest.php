<?php


namespace Google\Service\CloudSecurityToken;

class GoogleIdentityStsV1ExchangeTokenRequest extends \Google\Model
{
  
  public $audience;
  
  public $grantType;
  
  public $options;
  
  public $requestedTokenType;
  
  public $scope;
  
  public $subjectToken;
  
  public $subjectTokenType;

  
  public function setAudience($audience)
  {
    $this->audience = $audience;
  }
  
  public function getAudience()
  {
    return $this->audience;
  }
  
  public function setGrantType($grantType)
  {
    $this->grantType = $grantType;
  }
  
  public function getGrantType()
  {
    return $this->grantType;
  }
  
  public function setOptions($options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setRequestedTokenType($requestedTokenType)
  {
    $this->requestedTokenType = $requestedTokenType;
  }
  
  public function getRequestedTokenType()
  {
    return $this->requestedTokenType;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setSubjectToken($subjectToken)
  {
    $this->subjectToken = $subjectToken;
  }
  
  public function getSubjectToken()
  {
    return $this->subjectToken;
  }
  
  public function setSubjectTokenType($subjectTokenType)
  {
    $this->subjectTokenType = $subjectTokenType;
  }
  
  public function getSubjectTokenType()
  {
    return $this->subjectTokenType;
  }
}


class_alias(GoogleIdentityStsV1ExchangeTokenRequest::class, 'Google_Service_CloudSecurityToken_GoogleIdentityStsV1ExchangeTokenRequest');
