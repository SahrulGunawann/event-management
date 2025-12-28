<?php


namespace Google\Service\BigtableAdmin;

class StandardIsolation extends \Google\Model
{
  
  public const PRIORITY_PRIORITY_UNSPECIFIED = 'PRIORITY_UNSPECIFIED';
  public const PRIORITY_PRIORITY_LOW = 'PRIORITY_LOW';
  public const PRIORITY_PRIORITY_MEDIUM = 'PRIORITY_MEDIUM';
  public const PRIORITY_PRIORITY_HIGH = 'PRIORITY_HIGH';
  
  public $priority;

  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
}


class_alias(StandardIsolation::class, 'Google_Service_BigtableAdmin_StandardIsolation');
