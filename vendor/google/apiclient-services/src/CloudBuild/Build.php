<?php


namespace Google\Service\CloudBuild;

class Build extends \Google\Collection
{
  protected $collection_key = 'warnings';
  protected $approvalType = BuildApproval::class;
  protected $approvalDataType = '';
  protected $artifactsType = Artifacts::class;
  protected $artifactsDataType = '';
  protected $availableSecretsType = Secrets::class;
  protected $availableSecretsDataType = '';
  
  public $buildTriggerId;
  
  public $createTime;
  protected $failureInfoType = FailureInfo::class;
  protected $failureInfoDataType = '';
  
  public $finishTime;
  
  public $id;
  
  public $images;
  
  public $logUrl;
  
  public $logsBucket;
  
  public $name;
  protected $optionsType = BuildOptions::class;
  protected $optionsDataType = '';
  
  public $projectId;
  
  public $queueTtl;
  protected $resultsType = Results::class;
  protected $resultsDataType = '';
  protected $secretsType = Secret::class;
  protected $secretsDataType = 'array';
  
  public $serviceAccount;
  protected $sourceType = Source::class;
  protected $sourceDataType = '';
  protected $sourceProvenanceType = SourceProvenance::class;
  protected $sourceProvenanceDataType = '';
  
  public $startTime;
  
  public $status;
  
  public $statusDetail;
  protected $stepsType = BuildStep::class;
  protected $stepsDataType = 'array';
  
  public $substitutions;
  
  public $tags;
  
  public $timeout;
  protected $timingType = TimeSpan::class;
  protected $timingDataType = 'map';
  protected $warningsType = Warning::class;
  protected $warningsDataType = 'array';

  
  public function setApproval(BuildApproval $approval)
  {
    $this->approval = $approval;
  }
  
  public function getApproval()
  {
    return $this->approval;
  }
  
  public function setArtifacts(Artifacts $artifacts)
  {
    $this->artifacts = $artifacts;
  }
  
  public function getArtifacts()
  {
    return $this->artifacts;
  }
  
  public function setAvailableSecrets(Secrets $availableSecrets)
  {
    $this->availableSecrets = $availableSecrets;
  }
  
  public function getAvailableSecrets()
  {
    return $this->availableSecrets;
  }
  
  public function setBuildTriggerId($buildTriggerId)
  {
    $this->buildTriggerId = $buildTriggerId;
  }
  
  public function getBuildTriggerId()
  {
    return $this->buildTriggerId;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFailureInfo(FailureInfo $failureInfo)
  {
    $this->failureInfo = $failureInfo;
  }
  
  public function getFailureInfo()
  {
    return $this->failureInfo;
  }
  
  public function setFinishTime($finishTime)
  {
    $this->finishTime = $finishTime;
  }
  
  public function getFinishTime()
  {
    return $this->finishTime;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setImages($images)
  {
    $this->images = $images;
  }
  
  public function getImages()
  {
    return $this->images;
  }
  
  public function setLogUrl($logUrl)
  {
    $this->logUrl = $logUrl;
  }
  
  public function getLogUrl()
  {
    return $this->logUrl;
  }
  
  public function setLogsBucket($logsBucket)
  {
    $this->logsBucket = $logsBucket;
  }
  
  public function getLogsBucket()
  {
    return $this->logsBucket;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptions(BuildOptions $options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setQueueTtl($queueTtl)
  {
    $this->queueTtl = $queueTtl;
  }
  
  public function getQueueTtl()
  {
    return $this->queueTtl;
  }
  
  public function setResults(Results $results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
  
  public function setSecrets($secrets)
  {
    $this->secrets = $secrets;
  }
  
  public function getSecrets()
  {
    return $this->secrets;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setSource(Source $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setSourceProvenance(SourceProvenance $sourceProvenance)
  {
    $this->sourceProvenance = $sourceProvenance;
  }
  
  public function getSourceProvenance()
  {
    return $this->sourceProvenance;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStatusDetail($statusDetail)
  {
    $this->statusDetail = $statusDetail;
  }
  
  public function getStatusDetail()
  {
    return $this->statusDetail;
  }
  
  public function setSteps($steps)
  {
    $this->steps = $steps;
  }
  
  public function getSteps()
  {
    return $this->steps;
  }
  
  public function setSubstitutions($substitutions)
  {
    $this->substitutions = $substitutions;
  }
  
  public function getSubstitutions()
  {
    return $this->substitutions;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
  
  public function setTiming($timing)
  {
    $this->timing = $timing;
  }
  
  public function getTiming()
  {
    return $this->timing;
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


class_alias(Build::class, 'Google_Service_CloudBuild_Build');
