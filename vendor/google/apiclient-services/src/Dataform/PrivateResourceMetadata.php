<?php


namespace Google\Service\Dataform;

class PrivateResourceMetadata extends \Google\Model
{
  
  public $userScoped;

  
  public function setUserScoped($userScoped)
  {
    $this->userScoped = $userScoped;
  }
  
  public function getUserScoped()
  {
    return $this->userScoped;
  }
}


class_alias(PrivateResourceMetadata::class, 'Google_Service_Dataform_PrivateResourceMetadata');
