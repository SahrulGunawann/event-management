<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Notebook extends \Google\Model
{
  
  public $lastAuthor;
  
  public $name;
  
  public $notebookUpdateTime;
  
  public $service;

  
  public function setLastAuthor($lastAuthor)
  {
    $this->lastAuthor = $lastAuthor;
  }
  
  public function getLastAuthor()
  {
    return $this->lastAuthor;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotebookUpdateTime($notebookUpdateTime)
  {
    $this->notebookUpdateTime = $notebookUpdateTime;
  }
  
  public function getNotebookUpdateTime()
  {
    return $this->notebookUpdateTime;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(GoogleCloudSecuritycenterV2Notebook::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Notebook');
