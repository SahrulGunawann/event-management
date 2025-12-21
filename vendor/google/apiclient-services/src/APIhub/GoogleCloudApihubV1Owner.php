<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Owner extends \Google\Model
{
  
  public $displayName;
  
  public $email;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
}


class_alias(GoogleCloudApihubV1Owner::class, 'Google_Service_APIhub_GoogleCloudApihubV1Owner');
