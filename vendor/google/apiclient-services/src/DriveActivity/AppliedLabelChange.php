<?php


namespace Google\Service\DriveActivity;

class AppliedLabelChange extends \Google\Collection
{
  protected $collection_key = 'changes';
  protected $changesType = AppliedLabelChangeDetail::class;
  protected $changesDataType = 'array';

  
  public function setChanges($changes)
  {
    $this->changes = $changes;
  }
  
  public function getChanges()
  {
    return $this->changes;
  }
}


class_alias(AppliedLabelChange::class, 'Google_Service_DriveActivity_AppliedLabelChange');
