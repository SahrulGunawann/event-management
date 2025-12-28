<?php


namespace Google\Service\CloudBuild;

class NotifierMetadata extends \Google\Model
{
  
  public $name;
  
  public $notifier;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotifier($notifier)
  {
    $this->notifier = $notifier;
  }
  
  public function getNotifier()
  {
    return $this->notifier;
  }
}


class_alias(NotifierMetadata::class, 'Google_Service_CloudBuild_NotifierMetadata');
