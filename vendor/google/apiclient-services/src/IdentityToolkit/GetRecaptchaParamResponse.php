<?php


namespace Google\Service\IdentityToolkit;

class GetRecaptchaParamResponse extends \Google\Model
{
  
  public $kind;
  
  public $recaptchaSiteKey;
  
  public $recaptchaStoken;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRecaptchaSiteKey($recaptchaSiteKey)
  {
    $this->recaptchaSiteKey = $recaptchaSiteKey;
  }
  
  public function getRecaptchaSiteKey()
  {
    return $this->recaptchaSiteKey;
  }
  
  public function setRecaptchaStoken($recaptchaStoken)
  {
    $this->recaptchaStoken = $recaptchaStoken;
  }
  
  public function getRecaptchaStoken()
  {
    return $this->recaptchaStoken;
  }
}


class_alias(GetRecaptchaParamResponse::class, 'Google_Service_IdentityToolkit_GetRecaptchaParamResponse');
