<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Issue extends \Google\Collection
{
  
  public const ISSUE_TYPE_ISSUE_TYPE_UNSPECIFIED = 'ISSUE_TYPE_UNSPECIFIED';
  
  public const ISSUE_TYPE_CHOKEPOINT = 'CHOKEPOINT';
  
  public const ISSUE_TYPE_TOXIC_COMBINATION = 'TOXIC_COMBINATION';
  
  public const ISSUE_TYPE_INSIGHT = 'INSIGHT';
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_CRITICAL = 'CRITICAL';
  
  public const SEVERITY_HIGH = 'HIGH';
  
  public const SEVERITY_MEDIUM = 'MEDIUM';
  
  public const SEVERITY_LOW = 'LOW';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_INACTIVE = 'INACTIVE';
  protected $collection_key = 'securityContexts';
  
  public $createTime;
  
  public $description;
  
  public $detection;
  protected $domainsType = GoogleCloudSecuritycenterV2IssueDomain::class;
  protected $domainsDataType = 'array';
  
  public $exposureScore;
  
  public $issueType;
  
  public $lastObservationTime;
  protected $muteType = GoogleCloudSecuritycenterV2IssueMute::class;
  protected $muteDataType = '';
  
  public $name;
  protected $primaryResourceType = GoogleCloudSecuritycenterV2IssueResource::class;
  protected $primaryResourceDataType = '';
  protected $relatedFindingsType = GoogleCloudSecuritycenterV2IssueFinding::class;
  protected $relatedFindingsDataType = 'array';
  
  public $remediations;
  protected $secondaryResourcesType = GoogleCloudSecuritycenterV2IssueResource::class;
  protected $secondaryResourcesDataType = 'array';
  protected $securityContextsType = GoogleCloudSecuritycenterV2IssueSecurityContext::class;
  protected $securityContextsDataType = 'array';
  
  public $severity;
  
  public $state;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDetection($detection)
  {
    $this->detection = $detection;
  }
  
  public function getDetection()
  {
    return $this->detection;
  }
  
  public function setDomains($domains)
  {
    $this->domains = $domains;
  }
  
  public function getDomains()
  {
    return $this->domains;
  }
  public function setExposureScore($exposureScore)
  {
    $this->exposureScore = $exposureScore;
  }
  public function getExposureScore()
  {
    return $this->exposureScore;
  }
  
  public function setIssueType($issueType)
  {
    $this->issueType = $issueType;
  }
  
  public function getIssueType()
  {
    return $this->issueType;
  }
  
  public function setLastObservationTime($lastObservationTime)
  {
    $this->lastObservationTime = $lastObservationTime;
  }
  
  public function getLastObservationTime()
  {
    return $this->lastObservationTime;
  }
  
  public function setMute(GoogleCloudSecuritycenterV2IssueMute $mute)
  {
    $this->mute = $mute;
  }
  
  public function getMute()
  {
    return $this->mute;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrimaryResource(GoogleCloudSecuritycenterV2IssueResource $primaryResource)
  {
    $this->primaryResource = $primaryResource;
  }
  
  public function getPrimaryResource()
  {
    return $this->primaryResource;
  }
  
  public function setRelatedFindings($relatedFindings)
  {
    $this->relatedFindings = $relatedFindings;
  }
  
  public function getRelatedFindings()
  {
    return $this->relatedFindings;
  }
  
  public function setRemediations($remediations)
  {
    $this->remediations = $remediations;
  }
  
  public function getRemediations()
  {
    return $this->remediations;
  }
  
  public function setSecondaryResources($secondaryResources)
  {
    $this->secondaryResources = $secondaryResources;
  }
  
  public function getSecondaryResources()
  {
    return $this->secondaryResources;
  }
  
  public function setSecurityContexts($securityContexts)
  {
    $this->securityContexts = $securityContexts;
  }
  
  public function getSecurityContexts()
  {
    return $this->securityContexts;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudSecuritycenterV2Issue::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Issue');
