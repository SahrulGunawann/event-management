<?php


namespace Google\Service\CloudSearch;

class TaskActionMarkup extends \Google\Model
{
  
  public $reloadTasks;

  
  public function setReloadTasks($reloadTasks)
  {
    $this->reloadTasks = $reloadTasks;
  }
  
  public function getReloadTasks()
  {
    return $this->reloadTasks;
  }
}


class_alias(TaskActionMarkup::class, 'Google_Service_CloudSearch_TaskActionMarkup');
