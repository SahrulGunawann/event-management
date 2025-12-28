<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoAddress extends \Google\Collection
{
  protected $collection_key = 'tokens';
  
  public $email;
  
  public $name;
  protected $tokensType = EnterpriseCrmEventbusProtoToken::class;
  protected $tokensDataType = 'array';

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTokens($tokens)
  {
    $this->tokens = $tokens;
  }
  
  public function getTokens()
  {
    return $this->tokens;
  }
}


class_alias(EnterpriseCrmEventbusProtoAddress::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoAddress');
