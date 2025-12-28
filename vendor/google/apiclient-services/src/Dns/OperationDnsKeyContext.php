<?php


namespace Google\Service\Dns;

class OperationDnsKeyContext extends \Google\Model
{
  protected $newValueType = DnsKey::class;
  protected $newValueDataType = '';
  protected $oldValueType = DnsKey::class;
  protected $oldValueDataType = '';

  
  public function setNewValue(DnsKey $newValue)
  {
    $this->newValue = $newValue;
  }
  
  public function getNewValue()
  {
    return $this->newValue;
  }
  
  public function setOldValue(DnsKey $oldValue)
  {
    $this->oldValue = $oldValue;
  }
  
  public function getOldValue()
  {
    return $this->oldValue;
  }
}


class_alias(OperationDnsKeyContext::class, 'Google_Service_Dns_OperationDnsKeyContext');
