<?php


namespace Google\Service\Script;

class GoogleAppsScriptTypeUser extends \Google\Model
{
  
  public $domain;
  
  public $email;
  
  public $name;
  
  public $photoUrl;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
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
  
  public function setPhotoUrl($photoUrl)
  {
    $this->photoUrl = $photoUrl;
  }
  
  public function getPhotoUrl()
  {
    return $this->photoUrl;
  }
}


class_alias(GoogleAppsScriptTypeUser::class, 'Google_Service_Script_GoogleAppsScriptTypeUser');
