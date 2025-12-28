<?php


namespace Google\Service\Compute;

class Autoscaler extends \Google\Collection
{
  
  public const STATUS_ACTIVE = 'ACTIVE';
  
  public const STATUS_DELETING = 'DELETING';
  
  public const STATUS_ERROR = 'ERROR';
  
  public const STATUS_PENDING = 'PENDING';
  protected $collection_key = 'statusDetails';
  protected $autoscalingPolicyType = AutoscalingPolicy::class;
  protected $autoscalingPolicyDataType = '';
  
  public $creationTimestamp;
  
  public $description;
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $recommendedSize;
  
  public $region;
  protected $scalingScheduleStatusType = ScalingScheduleStatus::class;
  protected $scalingScheduleStatusDataType = 'map';
  
  public $selfLink;
  
  public $status;
  protected $statusDetailsType = AutoscalerStatusDetails::class;
  protected $statusDetailsDataType = 'array';
  
  public $target;
  
  public $zone;

  
  public function setAutoscalingPolicy(AutoscalingPolicy $autoscalingPolicy)
  {
    $this->autoscalingPolicy = $autoscalingPolicy;
  }
  
  public function getAutoscalingPolicy()
  {
    return $this->autoscalingPolicy;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRecommendedSize($recommendedSize)
  {
    $this->recommendedSize = $recommendedSize;
  }
  
  public function getRecommendedSize()
  {
    return $this->recommendedSize;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setScalingScheduleStatus($scalingScheduleStatus)
  {
    $this->scalingScheduleStatus = $scalingScheduleStatus;
  }
  
  public function getScalingScheduleStatus()
  {
    return $this->scalingScheduleStatus;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStatusDetails($statusDetails)
  {
    $this->statusDetails = $statusDetails;
  }
  
  public function getStatusDetails()
  {
    return $this->statusDetails;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(Autoscaler::class, 'Google_Service_Compute_Autoscaler');
