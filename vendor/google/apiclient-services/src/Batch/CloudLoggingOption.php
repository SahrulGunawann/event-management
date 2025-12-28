<?php


namespace Google\Service\Batch;

class CloudLoggingOption extends \Google\Model
{
  
  public $useGenericTaskMonitoredResource;

  
  public function setUseGenericTaskMonitoredResource($useGenericTaskMonitoredResource)
  {
    $this->useGenericTaskMonitoredResource = $useGenericTaskMonitoredResource;
  }
  
  public function getUseGenericTaskMonitoredResource()
  {
    return $this->useGenericTaskMonitoredResource;
  }
}


class_alias(CloudLoggingOption::class, 'Google_Service_Batch_CloudLoggingOption');
