<?php


namespace Google\Service\Meet;

class Participant extends \Google\Model
{
  protected $anonymousUserType = AnonymousUser::class;
  protected $anonymousUserDataType = '';
  
  public $earliestStartTime;
  
  public $latestEndTime;
  
  public $name;
  protected $phoneUserType = PhoneUser::class;
  protected $phoneUserDataType = '';
  protected $signedinUserType = SignedinUser::class;
  protected $signedinUserDataType = '';

  
  public function setAnonymousUser(AnonymousUser $anonymousUser)
  {
    $this->anonymousUser = $anonymousUser;
  }
  
  public function getAnonymousUser()
  {
    return $this->anonymousUser;
  }
  
  public function setEarliestStartTime($earliestStartTime)
  {
    $this->earliestStartTime = $earliestStartTime;
  }
  
  public function getEarliestStartTime()
  {
    return $this->earliestStartTime;
  }
  
  public function setLatestEndTime($latestEndTime)
  {
    $this->latestEndTime = $latestEndTime;
  }
  
  public function getLatestEndTime()
  {
    return $this->latestEndTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPhoneUser(PhoneUser $phoneUser)
  {
    $this->phoneUser = $phoneUser;
  }
  
  public function getPhoneUser()
  {
    return $this->phoneUser;
  }
  
  public function setSignedinUser(SignedinUser $signedinUser)
  {
    $this->signedinUser = $signedinUser;
  }
  
  public function getSignedinUser()
  {
    return $this->signedinUser;
  }
}


class_alias(Participant::class, 'Google_Service_Meet_Participant');
