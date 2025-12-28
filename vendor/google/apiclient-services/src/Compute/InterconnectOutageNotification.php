<?php


namespace Google\Service\Compute;

class InterconnectOutageNotification extends \Google\Collection
{
  
  public const ISSUE_TYPE_IT_OUTAGE = 'IT_OUTAGE';
  
  public const ISSUE_TYPE_IT_PARTIAL_OUTAGE = 'IT_PARTIAL_OUTAGE';
  
  public const ISSUE_TYPE_OUTAGE = 'OUTAGE';
  
  public const ISSUE_TYPE_PARTIAL_OUTAGE = 'PARTIAL_OUTAGE';
  
  public const SOURCE_GOOGLE = 'GOOGLE';
  
  public const SOURCE_NSRC_GOOGLE = 'NSRC_GOOGLE';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public const STATE_NS_ACTIVE = 'NS_ACTIVE';
  
  public const STATE_NS_CANCELED = 'NS_CANCELED';
  protected $collection_key = 'affectedCircuits';
  
  public $affectedCircuits;
  
  public $description;
  
  public $endTime;
  
  public $issueType;
  
  public $name;
  
  public $source;
  
  public $startTime;
  
  public $state;

  
  public function setAffectedCircuits($affectedCircuits)
  {
    $this->affectedCircuits = $affectedCircuits;
  }
  
  public function getAffectedCircuits()
  {
    return $this->affectedCircuits;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setIssueType($issueType)
  {
    $this->issueType = $issueType;
  }
  
  public function getIssueType()
  {
    return $this->issueType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(InterconnectOutageNotification::class, 'Google_Service_Compute_InterconnectOutageNotification');
