<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Finding extends \Google\Collection
{
  
  public const FINDING_CLASS_FINDING_CLASS_UNSPECIFIED = 'FINDING_CLASS_UNSPECIFIED';
  
  public const FINDING_CLASS_THREAT = 'THREAT';
  
  public const FINDING_CLASS_VULNERABILITY = 'VULNERABILITY';
  
  public const FINDING_CLASS_MISCONFIGURATION = 'MISCONFIGURATION';
  
  public const FINDING_CLASS_OBSERVATION = 'OBSERVATION';
  
  public const FINDING_CLASS_SCC_ERROR = 'SCC_ERROR';
  
  public const FINDING_CLASS_POSTURE_VIOLATION = 'POSTURE_VIOLATION';
  
  public const FINDING_CLASS_TOXIC_COMBINATION = 'TOXIC_COMBINATION';
  
  public const FINDING_CLASS_SENSITIVE_DATA_RISK = 'SENSITIVE_DATA_RISK';
  
  public const FINDING_CLASS_CHOKEPOINT = 'CHOKEPOINT';
  
  public const MUTE_MUTE_UNSPECIFIED = 'MUTE_UNSPECIFIED';
  
  public const MUTE_MUTED = 'MUTED';
  
  public const MUTE_UNMUTED = 'UNMUTED';
  
  public const MUTE_UNDEFINED = 'UNDEFINED';
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_CRITICAL = 'CRITICAL';
  
  public const SEVERITY_HIGH = 'HIGH';
  
  public const SEVERITY_MEDIUM = 'MEDIUM';
  
  public const SEVERITY_LOW = 'LOW';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_INACTIVE = 'INACTIVE';
  protected $collection_key = 'processes';
  protected $accessType = GoogleCloudSecuritycenterV2Access::class;
  protected $accessDataType = '';
  protected $affectedResourcesType = GoogleCloudSecuritycenterV2AffectedResources::class;
  protected $affectedResourcesDataType = '';
  protected $aiModelType = GoogleCloudSecuritycenterV2AiModel::class;
  protected $aiModelDataType = '';
  protected $applicationType = GoogleCloudSecuritycenterV2Application::class;
  protected $applicationDataType = '';
  protected $attackExposureType = GoogleCloudSecuritycenterV2AttackExposure::class;
  protected $attackExposureDataType = '';
  protected $backupDisasterRecoveryType = GoogleCloudSecuritycenterV2BackupDisasterRecovery::class;
  protected $backupDisasterRecoveryDataType = '';
  
  public $canonicalName;
  
  public $category;
  protected $chokepointType = GoogleCloudSecuritycenterV2Chokepoint::class;
  protected $chokepointDataType = '';
  protected $cloudArmorType = GoogleCloudSecuritycenterV2CloudArmor::class;
  protected $cloudArmorDataType = '';
  protected $cloudDlpDataProfileType = GoogleCloudSecuritycenterV2CloudDlpDataProfile::class;
  protected $cloudDlpDataProfileDataType = '';
  protected $cloudDlpInspectionType = GoogleCloudSecuritycenterV2CloudDlpInspection::class;
  protected $cloudDlpInspectionDataType = '';
  protected $complianceDetailsType = GoogleCloudSecuritycenterV2ComplianceDetails::class;
  protected $complianceDetailsDataType = '';
  protected $compliancesType = GoogleCloudSecuritycenterV2Compliance::class;
  protected $compliancesDataType = 'array';
  protected $connectionsType = GoogleCloudSecuritycenterV2Connection::class;
  protected $connectionsDataType = 'array';
  protected $contactsType = GoogleCloudSecuritycenterV2ContactDetails::class;
  protected $contactsDataType = 'map';
  protected $containersType = GoogleCloudSecuritycenterV2Container::class;
  protected $containersDataType = 'array';
  
  public $createTime;
  
  public $cryptoKeyName;
  protected $dataAccessEventsType = GoogleCloudSecuritycenterV2DataAccessEvent::class;
  protected $dataAccessEventsDataType = 'array';
  protected $dataFlowEventsType = GoogleCloudSecuritycenterV2DataFlowEvent::class;
  protected $dataFlowEventsDataType = 'array';
  protected $dataRetentionDeletionEventsType = GoogleCloudSecuritycenterV2DataRetentionDeletionEvent::class;
  protected $dataRetentionDeletionEventsDataType = 'array';
  protected $databaseType = GoogleCloudSecuritycenterV2Database::class;
  protected $databaseDataType = '';
  
  public $description;
  protected $diskType = GoogleCloudSecuritycenterV2Disk::class;
  protected $diskDataType = '';
  
  public $eventTime;
  protected $exfiltrationType = GoogleCloudSecuritycenterV2Exfiltration::class;
  protected $exfiltrationDataType = '';
  protected $externalSystemsType = GoogleCloudSecuritycenterV2ExternalSystem::class;
  protected $externalSystemsDataType = 'map';
  
  public $externalUri;
  protected $filesType = GoogleCloudSecuritycenterV2File::class;
  protected $filesDataType = 'array';
  
  public $findingClass;
  protected $groupMembershipsType = GoogleCloudSecuritycenterV2GroupMembership::class;
  protected $groupMembershipsDataType = 'array';
  protected $iamBindingsType = GoogleCloudSecuritycenterV2IamBinding::class;
  protected $iamBindingsDataType = 'array';
  protected $indicatorType = GoogleCloudSecuritycenterV2Indicator::class;
  protected $indicatorDataType = '';
  protected $ipRulesType = GoogleCloudSecuritycenterV2IpRules::class;
  protected $ipRulesDataType = '';
  protected $jobType = GoogleCloudSecuritycenterV2Job::class;
  protected $jobDataType = '';
  protected $kernelRootkitType = GoogleCloudSecuritycenterV2KernelRootkit::class;
  protected $kernelRootkitDataType = '';
  protected $kubernetesType = GoogleCloudSecuritycenterV2Kubernetes::class;
  protected $kubernetesDataType = '';
  protected $loadBalancersType = GoogleCloudSecuritycenterV2LoadBalancer::class;
  protected $loadBalancersDataType = 'array';
  protected $logEntriesType = GoogleCloudSecuritycenterV2LogEntry::class;
  protected $logEntriesDataType = 'array';
  protected $mitreAttackType = GoogleCloudSecuritycenterV2MitreAttack::class;
  protected $mitreAttackDataType = '';
  
  public $moduleName;
  
  public $mute;
  protected $muteInfoType = GoogleCloudSecuritycenterV2MuteInfo::class;
  protected $muteInfoDataType = '';
  
  public $muteInitiator;
  
  public $muteUpdateTime;
  
  public $name;
  protected $networksType = GoogleCloudSecuritycenterV2Network::class;
  protected $networksDataType = 'array';
  
  public $nextSteps;
  protected $notebookType = GoogleCloudSecuritycenterV2Notebook::class;
  protected $notebookDataType = '';
  protected $orgPoliciesType = GoogleCloudSecuritycenterV2OrgPolicy::class;
  protected $orgPoliciesDataType = 'array';
  
  public $parent;
  
  public $parentDisplayName;
  protected $processesType = GoogleCloudSecuritycenterV2Process::class;
  protected $processesDataType = 'array';
  
  public $resourceName;
  protected $securityMarksType = GoogleCloudSecuritycenterV2SecurityMarks::class;
  protected $securityMarksDataType = '';
  protected $securityPostureType = GoogleCloudSecuritycenterV2SecurityPosture::class;
  protected $securityPostureDataType = '';
  
  public $severity;
  
  public $sourceProperties;
  
  public $state;
  protected $toxicCombinationType = GoogleCloudSecuritycenterV2ToxicCombination::class;
  protected $toxicCombinationDataType = '';
  protected $vertexAiType = GoogleCloudSecuritycenterV2VertexAi::class;
  protected $vertexAiDataType = '';
  protected $vulnerabilityType = GoogleCloudSecuritycenterV2Vulnerability::class;
  protected $vulnerabilityDataType = '';

  
  public function setAccess(GoogleCloudSecuritycenterV2Access $access)
  {
    $this->access = $access;
  }
  
  public function getAccess()
  {
    return $this->access;
  }
  
  public function setAffectedResources(GoogleCloudSecuritycenterV2AffectedResources $affectedResources)
  {
    $this->affectedResources = $affectedResources;
  }
  
  public function getAffectedResources()
  {
    return $this->affectedResources;
  }
  
  public function setAiModel(GoogleCloudSecuritycenterV2AiModel $aiModel)
  {
    $this->aiModel = $aiModel;
  }
  
  public function getAiModel()
  {
    return $this->aiModel;
  }
  
  public function setApplication(GoogleCloudSecuritycenterV2Application $application)
  {
    $this->application = $application;
  }
  
  public function getApplication()
  {
    return $this->application;
  }
  
  public function setAttackExposure(GoogleCloudSecuritycenterV2AttackExposure $attackExposure)
  {
    $this->attackExposure = $attackExposure;
  }
  
  public function getAttackExposure()
  {
    return $this->attackExposure;
  }
  
  public function setBackupDisasterRecovery(GoogleCloudSecuritycenterV2BackupDisasterRecovery $backupDisasterRecovery)
  {
    $this->backupDisasterRecovery = $backupDisasterRecovery;
  }
  
  public function getBackupDisasterRecovery()
  {
    return $this->backupDisasterRecovery;
  }
  
  public function setCanonicalName($canonicalName)
  {
    $this->canonicalName = $canonicalName;
  }
  
  public function getCanonicalName()
  {
    return $this->canonicalName;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setChokepoint(GoogleCloudSecuritycenterV2Chokepoint $chokepoint)
  {
    $this->chokepoint = $chokepoint;
  }
  
  public function getChokepoint()
  {
    return $this->chokepoint;
  }
  
  public function setCloudArmor(GoogleCloudSecuritycenterV2CloudArmor $cloudArmor)
  {
    $this->cloudArmor = $cloudArmor;
  }
  
  public function getCloudArmor()
  {
    return $this->cloudArmor;
  }
  
  public function setCloudDlpDataProfile(GoogleCloudSecuritycenterV2CloudDlpDataProfile $cloudDlpDataProfile)
  {
    $this->cloudDlpDataProfile = $cloudDlpDataProfile;
  }
  
  public function getCloudDlpDataProfile()
  {
    return $this->cloudDlpDataProfile;
  }
  
  public function setCloudDlpInspection(GoogleCloudSecuritycenterV2CloudDlpInspection $cloudDlpInspection)
  {
    $this->cloudDlpInspection = $cloudDlpInspection;
  }
  
  public function getCloudDlpInspection()
  {
    return $this->cloudDlpInspection;
  }
  
  public function setComplianceDetails(GoogleCloudSecuritycenterV2ComplianceDetails $complianceDetails)
  {
    $this->complianceDetails = $complianceDetails;
  }
  
  public function getComplianceDetails()
  {
    return $this->complianceDetails;
  }
  
  public function setCompliances($compliances)
  {
    $this->compliances = $compliances;
  }
  
  public function getCompliances()
  {
    return $this->compliances;
  }
  
  public function setConnections($connections)
  {
    $this->connections = $connections;
  }
  
  public function getConnections()
  {
    return $this->connections;
  }
  
  public function setContacts($contacts)
  {
    $this->contacts = $contacts;
  }
  
  public function getContacts()
  {
    return $this->contacts;
  }
  
  public function setContainers($containers)
  {
    $this->containers = $containers;
  }
  
  public function getContainers()
  {
    return $this->containers;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCryptoKeyName($cryptoKeyName)
  {
    $this->cryptoKeyName = $cryptoKeyName;
  }
  
  public function getCryptoKeyName()
  {
    return $this->cryptoKeyName;
  }
  
  public function setDataAccessEvents($dataAccessEvents)
  {
    $this->dataAccessEvents = $dataAccessEvents;
  }
  
  public function getDataAccessEvents()
  {
    return $this->dataAccessEvents;
  }
  
  public function setDataFlowEvents($dataFlowEvents)
  {
    $this->dataFlowEvents = $dataFlowEvents;
  }
  
  public function getDataFlowEvents()
  {
    return $this->dataFlowEvents;
  }
  
  public function setDataRetentionDeletionEvents($dataRetentionDeletionEvents)
  {
    $this->dataRetentionDeletionEvents = $dataRetentionDeletionEvents;
  }
  
  public function getDataRetentionDeletionEvents()
  {
    return $this->dataRetentionDeletionEvents;
  }
  
  public function setDatabase(GoogleCloudSecuritycenterV2Database $database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisk(GoogleCloudSecuritycenterV2Disk $disk)
  {
    $this->disk = $disk;
  }
  
  public function getDisk()
  {
    return $this->disk;
  }
  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setExfiltration(GoogleCloudSecuritycenterV2Exfiltration $exfiltration)
  {
    $this->exfiltration = $exfiltration;
  }
  
  public function getExfiltration()
  {
    return $this->exfiltration;
  }
  
  public function setExternalSystems($externalSystems)
  {
    $this->externalSystems = $externalSystems;
  }
  
  public function getExternalSystems()
  {
    return $this->externalSystems;
  }
  
  public function setExternalUri($externalUri)
  {
    $this->externalUri = $externalUri;
  }
  
  public function getExternalUri()
  {
    return $this->externalUri;
  }
  
  public function setFiles($files)
  {
    $this->files = $files;
  }
  
  public function getFiles()
  {
    return $this->files;
  }
  
  public function setFindingClass($findingClass)
  {
    $this->findingClass = $findingClass;
  }
  
  public function getFindingClass()
  {
    return $this->findingClass;
  }
  
  public function setGroupMemberships($groupMemberships)
  {
    $this->groupMemberships = $groupMemberships;
  }
  
  public function getGroupMemberships()
  {
    return $this->groupMemberships;
  }
  
  public function setIamBindings($iamBindings)
  {
    $this->iamBindings = $iamBindings;
  }
  
  public function getIamBindings()
  {
    return $this->iamBindings;
  }
  
  public function setIndicator(GoogleCloudSecuritycenterV2Indicator $indicator)
  {
    $this->indicator = $indicator;
  }
  
  public function getIndicator()
  {
    return $this->indicator;
  }
  
  public function setIpRules(GoogleCloudSecuritycenterV2IpRules $ipRules)
  {
    $this->ipRules = $ipRules;
  }
  
  public function getIpRules()
  {
    return $this->ipRules;
  }
  
  public function setJob(GoogleCloudSecuritycenterV2Job $job)
  {
    $this->job = $job;
  }
  
  public function getJob()
  {
    return $this->job;
  }
  
  public function setKernelRootkit(GoogleCloudSecuritycenterV2KernelRootkit $kernelRootkit)
  {
    $this->kernelRootkit = $kernelRootkit;
  }
  
  public function getKernelRootkit()
  {
    return $this->kernelRootkit;
  }
  
  public function setKubernetes(GoogleCloudSecuritycenterV2Kubernetes $kubernetes)
  {
    $this->kubernetes = $kubernetes;
  }
  
  public function getKubernetes()
  {
    return $this->kubernetes;
  }
  
  public function setLoadBalancers($loadBalancers)
  {
    $this->loadBalancers = $loadBalancers;
  }
  
  public function getLoadBalancers()
  {
    return $this->loadBalancers;
  }
  
  public function setLogEntries($logEntries)
  {
    $this->logEntries = $logEntries;
  }
  
  public function getLogEntries()
  {
    return $this->logEntries;
  }
  
  public function setMitreAttack(GoogleCloudSecuritycenterV2MitreAttack $mitreAttack)
  {
    $this->mitreAttack = $mitreAttack;
  }
  
  public function getMitreAttack()
  {
    return $this->mitreAttack;
  }
  
  public function setModuleName($moduleName)
  {
    $this->moduleName = $moduleName;
  }
  
  public function getModuleName()
  {
    return $this->moduleName;
  }
  
  public function setMute($mute)
  {
    $this->mute = $mute;
  }
  
  public function getMute()
  {
    return $this->mute;
  }
  
  public function setMuteInfo(GoogleCloudSecuritycenterV2MuteInfo $muteInfo)
  {
    $this->muteInfo = $muteInfo;
  }
  
  public function getMuteInfo()
  {
    return $this->muteInfo;
  }
  
  public function setMuteInitiator($muteInitiator)
  {
    $this->muteInitiator = $muteInitiator;
  }
  
  public function getMuteInitiator()
  {
    return $this->muteInitiator;
  }
  
  public function setMuteUpdateTime($muteUpdateTime)
  {
    $this->muteUpdateTime = $muteUpdateTime;
  }
  
  public function getMuteUpdateTime()
  {
    return $this->muteUpdateTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworks($networks)
  {
    $this->networks = $networks;
  }
  
  public function getNetworks()
  {
    return $this->networks;
  }
  
  public function setNextSteps($nextSteps)
  {
    $this->nextSteps = $nextSteps;
  }
  
  public function getNextSteps()
  {
    return $this->nextSteps;
  }
  
  public function setNotebook(GoogleCloudSecuritycenterV2Notebook $notebook)
  {
    $this->notebook = $notebook;
  }
  
  public function getNotebook()
  {
    return $this->notebook;
  }
  
  public function setOrgPolicies($orgPolicies)
  {
    $this->orgPolicies = $orgPolicies;
  }
  
  public function getOrgPolicies()
  {
    return $this->orgPolicies;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setParentDisplayName($parentDisplayName)
  {
    $this->parentDisplayName = $parentDisplayName;
  }
  
  public function getParentDisplayName()
  {
    return $this->parentDisplayName;
  }
  
  public function setProcesses($processes)
  {
    $this->processes = $processes;
  }
  
  public function getProcesses()
  {
    return $this->processes;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setSecurityMarks(GoogleCloudSecuritycenterV2SecurityMarks $securityMarks)
  {
    $this->securityMarks = $securityMarks;
  }
  
  public function getSecurityMarks()
  {
    return $this->securityMarks;
  }
  
  public function setSecurityPosture(GoogleCloudSecuritycenterV2SecurityPosture $securityPosture)
  {
    $this->securityPosture = $securityPosture;
  }
  
  public function getSecurityPosture()
  {
    return $this->securityPosture;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setSourceProperties($sourceProperties)
  {
    $this->sourceProperties = $sourceProperties;
  }
  
  public function getSourceProperties()
  {
    return $this->sourceProperties;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setToxicCombination(GoogleCloudSecuritycenterV2ToxicCombination $toxicCombination)
  {
    $this->toxicCombination = $toxicCombination;
  }
  
  public function getToxicCombination()
  {
    return $this->toxicCombination;
  }
  
  public function setVertexAi(GoogleCloudSecuritycenterV2VertexAi $vertexAi)
  {
    $this->vertexAi = $vertexAi;
  }
  
  public function getVertexAi()
  {
    return $this->vertexAi;
  }
  
  public function setVulnerability(GoogleCloudSecuritycenterV2Vulnerability $vulnerability)
  {
    $this->vulnerability = $vulnerability;
  }
  
  public function getVulnerability()
  {
    return $this->vulnerability;
  }
}


class_alias(GoogleCloudSecuritycenterV2Finding::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Finding');
