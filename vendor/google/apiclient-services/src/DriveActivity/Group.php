<?php


namespace Google\Service\DriveActivity;

class Group extends \Google\Model
{
  
  public $email;
  
  public $title;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(Group::class, 'Google_Service_DriveActivity_Group');
