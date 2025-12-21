<?php


namespace Google\Service\WorkspaceEvents;

class OAuthFlows extends \Google\Model
{
  protected $authorizationCodeType = AuthorizationCodeOAuthFlow::class;
  protected $authorizationCodeDataType = '';
  protected $clientCredentialsType = ClientCredentialsOAuthFlow::class;
  protected $clientCredentialsDataType = '';
  protected $implicitType = ImplicitOAuthFlow::class;
  protected $implicitDataType = '';
  protected $passwordType = PasswordOAuthFlow::class;
  protected $passwordDataType = '';

  
  public function setAuthorizationCode(AuthorizationCodeOAuthFlow $authorizationCode)
  {
    $this->authorizationCode = $authorizationCode;
  }
  
  public function getAuthorizationCode()
  {
    return $this->authorizationCode;
  }
  
  public function setClientCredentials(ClientCredentialsOAuthFlow $clientCredentials)
  {
    $this->clientCredentials = $clientCredentials;
  }
  
  public function getClientCredentials()
  {
    return $this->clientCredentials;
  }
  
  public function setImplicit(ImplicitOAuthFlow $implicit)
  {
    $this->implicit = $implicit;
  }
  
  public function getImplicit()
  {
    return $this->implicit;
  }
  
  public function setPassword(PasswordOAuthFlow $password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
}


class_alias(OAuthFlows::class, 'Google_Service_WorkspaceEvents_OAuthFlows');
