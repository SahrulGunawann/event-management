<?php


namespace Google\Service\DeploymentManager;

class ResourceUpdate extends \Google\Collection
{
  
  public const INTENT_CREATE_OR_ACQUIRE = 'CREATE_OR_ACQUIRE';
  
  public const INTENT_DELETE = 'DELETE';
  
  public const INTENT_ACQUIRE = 'ACQUIRE';
  
  public const INTENT_UPDATE = 'UPDATE';
  
  public const INTENT_ABANDON = 'ABANDON';
  
  public const INTENT_CREATE = 'CREATE';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_IN_PREVIEW = 'IN_PREVIEW';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_ABORTED = 'ABORTED';
  protected $collection_key = 'warnings';
  protected $accessControlType = ResourceAccessControl::class;
  protected $accessControlDataType = '';
  protected $errorType = ResourceUpdateError::class;
  protected $errorDataType = '';
  
  public $finalProperties;
  
  public $intent;
  
  public $manifest;
  
  public $properties;
  
  public $state;
  protected $warningsType = ResourceUpdateWarnings::class;
  protected $warningsDataType = 'array';

  
  public function setAccessControl(ResourceAccessControl $accessControl)
  {
    $this->accessControl = $accessControl;
  }
  
  public function getAccessControl()
  {
    return $this->accessControl;
  }
  
  public function setError(ResourceUpdateError $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setFinalProperties($finalProperties)
  {
    $this->finalProperties = $finalProperties;
  }
  
  public function getFinalProperties()
  {
    return $this->finalProperties;
  }
  
  public function setIntent($intent)
  {
    $this->intent = $intent;
  }
  
  public function getIntent()
  {
    return $this->intent;
  }
  
  public function setManifest($manifest)
  {
    $this->manifest = $manifest;
  }
  
  public function getManifest()
  {
    return $this->manifest;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(ResourceUpdate::class, 'Google_Service_DeploymentManager_ResourceUpdate');
