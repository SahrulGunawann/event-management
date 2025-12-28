<?php


namespace Google\Service\Compute;

class StatefulPolicyPreservedStateDiskDevice extends \Google\Model
{
  public const AUTO_DELETE_NEVER = 'NEVER';
  public const AUTO_DELETE_ON_PERMANENT_INSTANCE_DELETION = 'ON_PERMANENT_INSTANCE_DELETION';
  
  public $autoDelete;

  
  public function setAutoDelete($autoDelete)
  {
    $this->autoDelete = $autoDelete;
  }
  
  public function getAutoDelete()
  {
    return $this->autoDelete;
  }
}


class_alias(StatefulPolicyPreservedStateDiskDevice::class, 'Google_Service_Compute_StatefulPolicyPreservedStateDiskDevice');
