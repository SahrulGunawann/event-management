<?php


namespace Google\Service\HangoutsChat;

class WorkflowDataSourceMarkup extends \Google\Model
{
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_USER = 'USER';
  
  public const TYPE_SPACE = 'SPACE';
  
  public const TYPE_USER_WITH_FREE_FORM = 'USER_WITH_FREE_FORM';
  
  public $includeVariables;
  
  public $type;

  
  public function setIncludeVariables($includeVariables)
  {
    $this->includeVariables = $includeVariables;
  }
  
  public function getIncludeVariables()
  {
    return $this->includeVariables;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(WorkflowDataSourceMarkup::class, 'Google_Service_HangoutsChat_WorkflowDataSourceMarkup');
