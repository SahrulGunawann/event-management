<?php


namespace Google\Service\MyBusinessVerifications;

class GenerateVerificationTokenResponse extends \Google\Model
{
  protected $tokenType = VerificationToken::class;
  protected $tokenDataType = '';

  
  public function setToken(VerificationToken $token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
}


class_alias(GenerateVerificationTokenResponse::class, 'Google_Service_MyBusinessVerifications_GenerateVerificationTokenResponse');
