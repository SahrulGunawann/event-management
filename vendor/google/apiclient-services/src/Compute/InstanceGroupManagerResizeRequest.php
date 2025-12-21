<?php


namespace Google\Service\Compute;

class InstanceGroupManagerResizeRequest extends \Google\Model
{
  
  public const STATE_ACCEPTED = 'ACCEPTED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public $creationTimestamp;
  
  public $description;
  
  public $id;
  
  public $kind;
  
  public $name;
  protected $requestedRunDurationType = Duration::class;
  protected $requestedRunDurationDataType = '';
  
  public $resizeBy;
  
  public $selfLink;
  
  public $selfLinkWithId;
  
  public $state;
  protected $statusType = InstanceGroupManagerResizeRequestStatus::class;
  protected $statusDataType = '';
  
  public $zone;

  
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
  
  public function setRequestedRunDuration(Duration $requestedRunDuration)
  {
    $this->requestedRunDuration = $requestedRunDuration;
  }
  
  public function getRequestedRunDuration()
  {
    return $this->requestedRunDuration;
  }
  
  public function setResizeBy($resizeBy)
  {
    $this->resizeBy = $resizeBy;
  }
  
  public function getResizeBy()
  {
    return $this->resizeBy;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSelfLinkWithId($selfLinkWithId)
  {
    $this->selfLinkWithId = $selfLinkWithId;
  }
  
  public function getSelfLinkWithId()
  {
    return $this->selfLinkWithId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStatus(InstanceGroupManagerResizeRequestStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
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


class_alias(InstanceGroupManagerResizeRequest::class, 'Google_Service_Compute_InstanceGroupManagerResizeRequest');
