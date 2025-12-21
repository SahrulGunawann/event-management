<?php


namespace Google\Service\AndroidEnterprise;

class SignupInfo extends \Google\Model
{
  
  public $completionToken;
  
  public $kind;
  
  public $url;

  
  public function setCompletionToken($completionToken)
  {
    $this->completionToken = $completionToken;
  }
  
  public function getCompletionToken()
  {
    return $this->completionToken;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(SignupInfo::class, 'Google_Service_AndroidEnterprise_SignupInfo');
