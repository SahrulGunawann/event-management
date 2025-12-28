<?php


namespace Google\Service\Dataform;

class CommitAuthor extends \Google\Model
{
  
  public $emailAddress;
  
  public $name;

  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(CommitAuthor::class, 'Google_Service_Dataform_CommitAuthor');
