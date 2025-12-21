<?php


namespace Google\Service\SecurityCommandCenter;

class TicketInfo extends \Google\Model
{
  
  public $assignee;
  
  public $description;
  
  public $id;
  
  public $status;
  
  public $updateTime;
  
  public $uri;

  
  public function setAssignee($assignee)
  {
    $this->assignee = $assignee;
  }
  
  public function getAssignee()
  {
    return $this->assignee;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(TicketInfo::class, 'Google_Service_SecurityCommandCenter_TicketInfo');
