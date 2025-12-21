<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedJustificationPerson extends \Google\Model
{
  
  public $isRecipient;
  protected $userType = UserId::class;
  protected $userDataType = '';

  
  public function setIsRecipient($isRecipient)
  {
    $this->isRecipient = $isRecipient;
  }
  
  public function getIsRecipient()
  {
    return $this->isRecipient;
  }
  
  public function setUser(UserId $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(AppsDynamiteSharedJustificationPerson::class, 'Google_Service_CloudSearch_AppsDynamiteSharedJustificationPerson');
