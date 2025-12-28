<?php


namespace Google\Service\Monitoring;

class UptimeCheckConfig extends \Google\Collection
{
  
  public const CHECKER_TYPE_CHECKER_TYPE_UNSPECIFIED = 'CHECKER_TYPE_UNSPECIFIED';
  
  public const CHECKER_TYPE_STATIC_IP_CHECKERS = 'STATIC_IP_CHECKERS';
  
  public const CHECKER_TYPE_VPC_CHECKERS = 'VPC_CHECKERS';
  protected $collection_key = 'selectedRegions';
  
  public $checkerType;
  protected $contentMatchersType = ContentMatcher::class;
  protected $contentMatchersDataType = 'array';
  
  public $disabled;
  
  public $displayName;
  protected $httpCheckType = HttpCheck::class;
  protected $httpCheckDataType = '';
  protected $internalCheckersType = InternalChecker::class;
  protected $internalCheckersDataType = 'array';
  
  public $isInternal;
  
  public $logCheckFailures;
  protected $monitoredResourceType = MonitoredResource::class;
  protected $monitoredResourceDataType = '';
  
  public $name;
  
  public $period;
  protected $resourceGroupType = ResourceGroup::class;
  protected $resourceGroupDataType = '';
  
  public $selectedRegions;
  protected $syntheticMonitorType = SyntheticMonitorTarget::class;
  protected $syntheticMonitorDataType = '';
  protected $tcpCheckType = TcpCheck::class;
  protected $tcpCheckDataType = '';
  
  public $timeout;
  
  public $userLabels;

  
  public function setCheckerType($checkerType)
  {
    $this->checkerType = $checkerType;
  }
  
  public function getCheckerType()
  {
    return $this->checkerType;
  }
  
  public function setContentMatchers($contentMatchers)
  {
    $this->contentMatchers = $contentMatchers;
  }
  
  public function getContentMatchers()
  {
    return $this->contentMatchers;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setHttpCheck(HttpCheck $httpCheck)
  {
    $this->httpCheck = $httpCheck;
  }
  
  public function getHttpCheck()
  {
    return $this->httpCheck;
  }
  
  public function setInternalCheckers($internalCheckers)
  {
    $this->internalCheckers = $internalCheckers;
  }
  
  public function getInternalCheckers()
  {
    return $this->internalCheckers;
  }
  
  public function setIsInternal($isInternal)
  {
    $this->isInternal = $isInternal;
  }
  
  public function getIsInternal()
  {
    return $this->isInternal;
  }
  
  public function setLogCheckFailures($logCheckFailures)
  {
    $this->logCheckFailures = $logCheckFailures;
  }
  
  public function getLogCheckFailures()
  {
    return $this->logCheckFailures;
  }
  
  public function setMonitoredResource(MonitoredResource $monitoredResource)
  {
    $this->monitoredResource = $monitoredResource;
  }
  
  public function getMonitoredResource()
  {
    return $this->monitoredResource;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPeriod($period)
  {
    $this->period = $period;
  }
  
  public function getPeriod()
  {
    return $this->period;
  }
  
  public function setResourceGroup(ResourceGroup $resourceGroup)
  {
    $this->resourceGroup = $resourceGroup;
  }
  
  public function getResourceGroup()
  {
    return $this->resourceGroup;
  }
  
  public function setSelectedRegions($selectedRegions)
  {
    $this->selectedRegions = $selectedRegions;
  }
  
  public function getSelectedRegions()
  {
    return $this->selectedRegions;
  }
  
  public function setSyntheticMonitor(SyntheticMonitorTarget $syntheticMonitor)
  {
    $this->syntheticMonitor = $syntheticMonitor;
  }
  
  public function getSyntheticMonitor()
  {
    return $this->syntheticMonitor;
  }
  
  public function setTcpCheck(TcpCheck $tcpCheck)
  {
    $this->tcpCheck = $tcpCheck;
  }
  
  public function getTcpCheck()
  {
    return $this->tcpCheck;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
  
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  
  public function getUserLabels()
  {
    return $this->userLabels;
  }
}


class_alias(UptimeCheckConfig::class, 'Google_Service_Monitoring_UptimeCheckConfig');
