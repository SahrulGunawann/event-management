<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoSuspensionResolutionInfoAudit extends \Google\Model
{
  
  public $resolvedBy;
  
  public $resolvedByCpi;
  
  public $timestamp;

  
  public function setResolvedBy($resolvedBy)
  {
    $this->resolvedBy = $resolvedBy;
  }
  
  public function getResolvedBy()
  {
    return $this->resolvedBy;
  }
  
  public function setResolvedByCpi($resolvedByCpi)
  {
    $this->resolvedByCpi = $resolvedByCpi;
  }
  
  public function getResolvedByCpi()
  {
    return $this->resolvedByCpi;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
}


class_alias(EnterpriseCrmEventbusProtoSuspensionResolutionInfoAudit::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoSuspensionResolutionInfoAudit');
