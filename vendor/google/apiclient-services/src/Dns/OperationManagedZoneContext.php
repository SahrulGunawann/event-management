<?php


namespace Google\Service\Dns;

class OperationManagedZoneContext extends \Google\Model
{
  protected $newValueType = ManagedZone::class;
  protected $newValueDataType = '';
  protected $oldValueType = ManagedZone::class;
  protected $oldValueDataType = '';

  
  public function setNewValue(ManagedZone $newValue)
  {
    $this->newValue = $newValue;
  }
  
  public function getNewValue()
  {
    return $this->newValue;
  }
  
  public function setOldValue(ManagedZone $oldValue)
  {
    $this->oldValue = $oldValue;
  }
  
  public function getOldValue()
  {
    return $this->oldValue;
  }
}


class_alias(OperationManagedZoneContext::class, 'Google_Service_Dns_OperationManagedZoneContext');
