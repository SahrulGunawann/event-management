<?php


namespace Google\Service\WorkspaceEvents;

class PushNotificationConfig extends \Google\Model
{
  protected $authenticationType = AuthenticationInfo::class;
  protected $authenticationDataType = '';
  
  public $id;
  
  public $token;
  
  public $url;

  
  public function setAuthentication(AuthenticationInfo $authentication)
  {
    $this->authentication = $authentication;
  }
  
  public function getAuthentication()
  {
    return $this->authentication;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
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


class_alias(PushNotificationConfig::class, 'Google_Service_WorkspaceEvents_PushNotificationConfig');
