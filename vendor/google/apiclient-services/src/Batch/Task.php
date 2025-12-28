<?php


namespace Google\Service\Batch;

class Task extends \Google\Model
{
  
  public $name;
  protected $statusType = TaskStatus::class;
  protected $statusDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStatus(TaskStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(Task::class, 'Google_Service_Batch_Task');
