<?php


namespace Google\Service\AndroidManagement;

class ModifyPolicyApplicationsRequest extends \Google\Collection
{
  protected $collection_key = 'changes';
  protected $changesType = ApplicationPolicyChange::class;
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


class_alias(ModifyPolicyApplicationsRequest::class, 'Google_Service_AndroidManagement_ModifyPolicyApplicationsRequest');
