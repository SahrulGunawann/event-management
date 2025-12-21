<?php


namespace Google\Service\Container;

class WorkloadMetadataConfig extends \Google\Model
{
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_GCE_METADATA = 'GCE_METADATA';
  
  public const MODE_GKE_METADATA = 'GKE_METADATA';
  
  public $mode;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(WorkloadMetadataConfig::class, 'Google_Service_Container_WorkloadMetadataConfig');
