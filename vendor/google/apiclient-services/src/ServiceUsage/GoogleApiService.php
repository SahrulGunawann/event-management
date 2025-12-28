<?php


namespace Google\Service\ServiceUsage;

class GoogleApiService extends \Google\Collection
{
  protected $collection_key = 'types';
  protected $apisType = Api::class;
  protected $apisDataType = 'array';
  protected $aspectsType = Aspect::class;
  protected $aspectsDataType = 'array';
  protected $authenticationType = Authentication::class;
  protected $authenticationDataType = '';
  protected $backendType = Backend::class;
  protected $backendDataType = '';
  protected $billingType = Billing::class;
  protected $billingDataType = '';
  
  public $configVersion;
  protected $contextType = Context::class;
  protected $contextDataType = '';
  protected $controlType = Control::class;
  protected $controlDataType = '';
  protected $customErrorType = CustomError::class;
  protected $customErrorDataType = '';
  protected $documentationType = Documentation::class;
  protected $documentationDataType = '';
  protected $endpointsType = Endpoint::class;
  protected $endpointsDataType = 'array';
  protected $enumsType = Enum::class;
  protected $enumsDataType = 'array';
  protected $httpType = Http::class;
  protected $httpDataType = '';
  
  public $id;
  protected $loggingType = Logging::class;
  protected $loggingDataType = '';
  protected $logsType = LogDescriptor::class;
  protected $logsDataType = 'array';
  protected $metricsType = MetricDescriptor::class;
  protected $metricsDataType = 'array';
  protected $monitoredResourcesType = MonitoredResourceDescriptor::class;
  protected $monitoredResourcesDataType = 'array';
  protected $monitoringType = Monitoring::class;
  protected $monitoringDataType = '';
  
  public $name;
  
  public $producerProjectId;
  protected $publishingType = Publishing::class;
  protected $publishingDataType = '';
  protected $quotaType = Quota::class;
  protected $quotaDataType = '';
  protected $sourceInfoType = SourceInfo::class;
  protected $sourceInfoDataType = '';
  protected $systemParametersType = SystemParameters::class;
  protected $systemParametersDataType = '';
  protected $systemTypesType = Type::class;
  protected $systemTypesDataType = 'array';
  
  public $title;
  protected $typesType = Type::class;
  protected $typesDataType = 'array';
  protected $usageType = Usage::class;
  protected $usageDataType = '';

  
  public function setApis($apis)
  {
    $this->apis = $apis;
  }
  
  public function getApis()
  {
    return $this->apis;
  }
  
  public function setAspects($aspects)
  {
    $this->aspects = $aspects;
  }
  
  public function getAspects()
  {
    return $this->aspects;
  }
  
  public function setAuthentication(Authentication $authentication)
  {
    $this->authentication = $authentication;
  }
  
  public function getAuthentication()
  {
    return $this->authentication;
  }
  
  public function setBackend(Backend $backend)
  {
    $this->backend = $backend;
  }
  
  public function getBackend()
  {
    return $this->backend;
  }
  
  public function setBilling(Billing $billing)
  {
    $this->billing = $billing;
  }
  
  public function getBilling()
  {
    return $this->billing;
  }
  
  public function setConfigVersion($configVersion)
  {
    $this->configVersion = $configVersion;
  }
  
  public function getConfigVersion()
  {
    return $this->configVersion;
  }
  
  public function setContext(Context $context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setControl(Control $control)
  {
    $this->control = $control;
  }
  
  public function getControl()
  {
    return $this->control;
  }
  
  public function setCustomError(CustomError $customError)
  {
    $this->customError = $customError;
  }
  
  public function getCustomError()
  {
    return $this->customError;
  }
  
  public function setDocumentation(Documentation $documentation)
  {
    $this->documentation = $documentation;
  }
  
  public function getDocumentation()
  {
    return $this->documentation;
  }
  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
  
  public function setEnums($enums)
  {
    $this->enums = $enums;
  }
  
  public function getEnums()
  {
    return $this->enums;
  }
  
  public function setHttp(Http $http)
  {
    $this->http = $http;
  }
  
  public function getHttp()
  {
    return $this->http;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLogging(Logging $logging)
  {
    $this->logging = $logging;
  }
  
  public function getLogging()
  {
    return $this->logging;
  }
  
  public function setLogs($logs)
  {
    $this->logs = $logs;
  }
  
  public function getLogs()
  {
    return $this->logs;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setMonitoredResources($monitoredResources)
  {
    $this->monitoredResources = $monitoredResources;
  }
  
  public function getMonitoredResources()
  {
    return $this->monitoredResources;
  }
  
  public function setMonitoring(Monitoring $monitoring)
  {
    $this->monitoring = $monitoring;
  }
  
  public function getMonitoring()
  {
    return $this->monitoring;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProducerProjectId($producerProjectId)
  {
    $this->producerProjectId = $producerProjectId;
  }
  
  public function getProducerProjectId()
  {
    return $this->producerProjectId;
  }
  
  public function setPublishing(Publishing $publishing)
  {
    $this->publishing = $publishing;
  }
  
  public function getPublishing()
  {
    return $this->publishing;
  }
  
  public function setQuota(Quota $quota)
  {
    $this->quota = $quota;
  }
  
  public function getQuota()
  {
    return $this->quota;
  }
  
  public function setSourceInfo(SourceInfo $sourceInfo)
  {
    $this->sourceInfo = $sourceInfo;
  }
  
  public function getSourceInfo()
  {
    return $this->sourceInfo;
  }
  
  public function setSystemParameters(SystemParameters $systemParameters)
  {
    $this->systemParameters = $systemParameters;
  }
  
  public function getSystemParameters()
  {
    return $this->systemParameters;
  }
  
  public function setSystemTypes($systemTypes)
  {
    $this->systemTypes = $systemTypes;
  }
  
  public function getSystemTypes()
  {
    return $this->systemTypes;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setTypes($types)
  {
    $this->types = $types;
  }
  
  public function getTypes()
  {
    return $this->types;
  }
  
  public function setUsage(Usage $usage)
  {
    $this->usage = $usage;
  }
  
  public function getUsage()
  {
    return $this->usage;
  }
}


class_alias(GoogleApiService::class, 'Google_Service_ServiceUsage_GoogleApiService');
