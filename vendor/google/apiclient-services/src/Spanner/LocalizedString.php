<?php


namespace Google\Service\Spanner;

class LocalizedString extends \Google\Model
{
  
  public $args;
  
  public $message;
  
  public $token;

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
}


class_alias(LocalizedString::class, 'Google_Service_Spanner_LocalizedString');
