<?php


namespace Google\Service\Dataform;

class ActionErrorTable extends \Google\Model
{
  
  public $retentionDays;
  protected $targetType = Target::class;
  protected $targetDataType = '';

  
  public function setRetentionDays($retentionDays)
  {
    $this->retentionDays = $retentionDays;
  }
  
  public function getRetentionDays()
  {
    return $this->retentionDays;
  }
  
  public function setTarget(Target $target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(ActionErrorTable::class, 'Google_Service_Dataform_ActionErrorTable');
