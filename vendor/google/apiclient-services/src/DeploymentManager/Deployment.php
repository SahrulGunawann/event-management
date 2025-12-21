<?php


namespace Google\Service\DeploymentManager;

class Deployment extends \Google\Collection
{
  protected $collection_key = 'labels';
  
  public $description;
  
  public $fingerprint;
  
  public $id;
  
  public $insertTime;
  protected $labelsType = DeploymentLabelEntry::class;
  protected $labelsDataType = 'array';
  
  public $manifest;
  
  public $name;
  protected $operationType = Operation::class;
  protected $operationDataType = '';
  
  public $selfLink;
  protected $targetType = TargetConfiguration::class;
  protected $targetDataType = '';
  protected $updateType = DeploymentUpdate::class;
  protected $updateDataType = '';
  
  public $updateTime;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInsertTime($insertTime)
  {
    $this->insertTime = $insertTime;
  }
  
  public function getInsertTime()
  {
    return $this->insertTime;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setManifest($manifest)
  {
    $this->manifest = $manifest;
  }
  
  public function getManifest()
  {
    return $this->manifest;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOperation(Operation $operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setTarget(TargetConfiguration $target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
  
  public function setUpdate(DeploymentUpdate $update)
  {
    $this->update = $update;
  }
  
  public function getUpdate()
  {
    return $this->update;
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


class_alias(Deployment::class, 'Google_Service_DeploymentManager_Deployment');
