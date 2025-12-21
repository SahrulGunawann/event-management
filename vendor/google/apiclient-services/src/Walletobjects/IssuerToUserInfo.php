<?php


namespace Google\Service\Walletobjects;

class IssuerToUserInfo extends \Google\Model
{
  public const ACTION_ACTION_UNSPECIFIED = 'ACTION_UNSPECIFIED';
  public const ACTION_S2AP = 'S2AP';
  
  public const ACTION_s2ap = 's2ap';
  public const ACTION_SIGN_UP = 'SIGN_UP';
  
  public const ACTION_signUp = 'signUp';
  
  public $action;
  protected $signUpInfoType = SignUpInfo::class;
  protected $signUpInfoDataType = '';
  
  public $url;
  
  public $value;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setSignUpInfo(SignUpInfo $signUpInfo)
  {
    $this->signUpInfo = $signUpInfo;
  }
  
  public function getSignUpInfo()
  {
    return $this->signUpInfo;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(IssuerToUserInfo::class, 'Google_Service_Walletobjects_IssuerToUserInfo');
