<?php


namespace Google\Service\GKEOnPrem;

class ResourceStatus extends \Google\Collection
{
  protected $collection_key = 'conditions';
  protected $conditionsType = ResourceCondition::class;
  protected $conditionsDataType = 'array';
  
  public $errorMessage;
  
  public $version;
  protected $versionsType = Versions::class;
  protected $versionsDataType = '';

  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
  
  public function setVersions(Versions $versions)
  {
    $this->versions = $versions;
  }
  
  public function getVersions()
  {
    return $this->versions;
  }
}


class_alias(ResourceStatus::class, 'Google_Service_GKEOnPrem_ResourceStatus');
