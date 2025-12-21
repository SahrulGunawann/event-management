<?php


namespace Google\Service\OSConfig;

class OSPolicyAssignment extends \Google\Collection
{
  
  public const ROLLOUT_STATE_ROLLOUT_STATE_UNSPECIFIED = 'ROLLOUT_STATE_UNSPECIFIED';
  
  public const ROLLOUT_STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const ROLLOUT_STATE_CANCELLING = 'CANCELLING';
  
  public const ROLLOUT_STATE_CANCELLED = 'CANCELLED';
  
  public const ROLLOUT_STATE_SUCCEEDED = 'SUCCEEDED';
  protected $collection_key = 'osPolicies';
  
  public $baseline;
  
  public $deleted;
  
  public $description;
  
  public $etag;
  protected $instanceFilterType = OSPolicyAssignmentInstanceFilter::class;
  protected $instanceFilterDataType = '';
  
  public $name;
  protected $osPoliciesType = OSPolicy::class;
  protected $osPoliciesDataType = 'array';
  
  public $reconciling;
  
  public $revisionCreateTime;
  
  public $revisionId;
  protected $rolloutType = OSPolicyAssignmentRollout::class;
  protected $rolloutDataType = '';
  
  public $rolloutState;
  
  public $uid;

  
  public function setBaseline($baseline)
  {
    $this->baseline = $baseline;
  }
  
  public function getBaseline()
  {
    return $this->baseline;
  }
  
  public function setDeleted($deleted)
  {
    $this->deleted = $deleted;
  }
  
  public function getDeleted()
  {
    return $this->deleted;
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
  
  public function setInstanceFilter(OSPolicyAssignmentInstanceFilter $instanceFilter)
  {
    $this->instanceFilter = $instanceFilter;
  }
  
  public function getInstanceFilter()
  {
    return $this->instanceFilter;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOsPolicies($osPolicies)
  {
    $this->osPolicies = $osPolicies;
  }
  
  public function getOsPolicies()
  {
    return $this->osPolicies;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setRevisionCreateTime($revisionCreateTime)
  {
    $this->revisionCreateTime = $revisionCreateTime;
  }
  
  public function getRevisionCreateTime()
  {
    return $this->revisionCreateTime;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setRollout(OSPolicyAssignmentRollout $rollout)
  {
    $this->rollout = $rollout;
  }
  
  public function getRollout()
  {
    return $this->rollout;
  }
  
  public function setRolloutState($rolloutState)
  {
    $this->rolloutState = $rolloutState;
  }
  
  public function getRolloutState()
  {
    return $this->rolloutState;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(OSPolicyAssignment::class, 'Google_Service_OSConfig_OSPolicyAssignment');
