<?php


namespace Google\Service\Compute;

class PreviewFeature extends \Google\Model
{
  public const ACTIVATION_STATUS_ACTIVATION_STATE_UNSPECIFIED = 'ACTIVATION_STATE_UNSPECIFIED';
  public const ACTIVATION_STATUS_DISABLED = 'DISABLED';
  public const ACTIVATION_STATUS_ENABLED = 'ENABLED';
  
  public $activationStatus;
  
  public $creationTimestamp;
  
  public $description;
  
  public $id;
  
  public $kind;
  
  public $name;
  protected $rolloutOperationType = PreviewFeatureRolloutOperation::class;
  protected $rolloutOperationDataType = '';
  
  public $selfLink;
  protected $statusType = PreviewFeatureStatus::class;
  protected $statusDataType = '';

  
  public function setActivationStatus($activationStatus)
  {
    $this->activationStatus = $activationStatus;
  }
  
  public function getActivationStatus()
  {
    return $this->activationStatus;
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
  
  public function setRolloutOperation(PreviewFeatureRolloutOperation $rolloutOperation)
  {
    $this->rolloutOperation = $rolloutOperation;
  }
  
  public function getRolloutOperation()
  {
    return $this->rolloutOperation;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setStatus(PreviewFeatureStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(PreviewFeature::class, 'Google_Service_Compute_PreviewFeature');
