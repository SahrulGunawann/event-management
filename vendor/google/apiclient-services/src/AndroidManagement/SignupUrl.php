<?php


namespace Google\Service\AndroidManagement;

class SignupUrl extends \Google\Model
{
  
  public $name;
  
  public $url;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(SignupUrl::class, 'Google_Service_AndroidManagement_SignupUrl');
