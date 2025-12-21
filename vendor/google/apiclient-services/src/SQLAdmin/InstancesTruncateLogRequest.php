<?php


namespace Google\Service\SQLAdmin;

class InstancesTruncateLogRequest extends \Google\Model
{
  protected $truncateLogContextType = TruncateLogContext::class;
  protected $truncateLogContextDataType = '';

  
  public function setTruncateLogContext(TruncateLogContext $truncateLogContext)
  {
    $this->truncateLogContext = $truncateLogContext;
  }
  
  public function getTruncateLogContext()
  {
    return $this->truncateLogContext;
  }
}


class_alias(InstancesTruncateLogRequest::class, 'Google_Service_SQLAdmin_InstancesTruncateLogRequest');
