<?php


namespace Google\Service\BigtableAdmin;

class AppProfile extends \Google\Model
{
  
  public const PRIORITY_PRIORITY_UNSPECIFIED = 'PRIORITY_UNSPECIFIED';
  public const PRIORITY_PRIORITY_LOW = 'PRIORITY_LOW';
  public const PRIORITY_PRIORITY_MEDIUM = 'PRIORITY_MEDIUM';
  public const PRIORITY_PRIORITY_HIGH = 'PRIORITY_HIGH';
  protected $dataBoostIsolationReadOnlyType = DataBoostIsolationReadOnly::class;
  protected $dataBoostIsolationReadOnlyDataType = '';
  
  public $description;
  
  public $etag;
  protected $multiClusterRoutingUseAnyType = MultiClusterRoutingUseAny::class;
  protected $multiClusterRoutingUseAnyDataType = '';
  
  public $name;
  
  public $priority;
  protected $singleClusterRoutingType = SingleClusterRouting::class;
  protected $singleClusterRoutingDataType = '';
  protected $standardIsolationType = StandardIsolation::class;
  protected $standardIsolationDataType = '';

  
  public function setDataBoostIsolationReadOnly(DataBoostIsolationReadOnly $dataBoostIsolationReadOnly)
  {
    $this->dataBoostIsolationReadOnly = $dataBoostIsolationReadOnly;
  }
  
  public function getDataBoostIsolationReadOnly()
  {
    return $this->dataBoostIsolationReadOnly;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setMultiClusterRoutingUseAny(MultiClusterRoutingUseAny $multiClusterRoutingUseAny)
  {
    $this->multiClusterRoutingUseAny = $multiClusterRoutingUseAny;
  }
  
  public function getMultiClusterRoutingUseAny()
  {
    return $this->multiClusterRoutingUseAny;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setSingleClusterRouting(SingleClusterRouting $singleClusterRouting)
  {
    $this->singleClusterRouting = $singleClusterRouting;
  }
  
  public function getSingleClusterRouting()
  {
    return $this->singleClusterRouting;
  }
  
  public function setStandardIsolation(StandardIsolation $standardIsolation)
  {
    $this->standardIsolation = $standardIsolation;
  }
  
  public function getStandardIsolation()
  {
    return $this->standardIsolation;
  }
}


class_alias(AppProfile::class, 'Google_Service_BigtableAdmin_AppProfile');
