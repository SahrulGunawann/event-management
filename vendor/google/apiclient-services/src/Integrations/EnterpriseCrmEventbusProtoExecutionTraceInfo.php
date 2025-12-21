<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoExecutionTraceInfo extends \Google\Model
{
  
  public $parentEventExecutionInfoId;
  
  public $traceId;

  
  public function setParentEventExecutionInfoId($parentEventExecutionInfoId)
  {
    $this->parentEventExecutionInfoId = $parentEventExecutionInfoId;
  }
  
  public function getParentEventExecutionInfoId()
  {
    return $this->parentEventExecutionInfoId;
  }
  
  public function setTraceId($traceId)
  {
    $this->traceId = $traceId;
  }
  
  public function getTraceId()
  {
    return $this->traceId;
  }
}


class_alias(EnterpriseCrmEventbusProtoExecutionTraceInfo::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoExecutionTraceInfo');
