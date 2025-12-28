<?php


namespace Google\Service\OSConfig;

class PatchJob extends \Google\Model
{
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $dryRun;
  
  public $duration;
  
  public $errorMessage;
  protected $instanceDetailsSummaryType = PatchJobInstanceDetailsSummary::class;
  protected $instanceDetailsSummaryDataType = '';
  protected $instanceFilterType = PatchInstanceFilter::class;
  protected $instanceFilterDataType = '';
  
  public $name;
  protected $patchConfigType = PatchConfig::class;
  protected $patchConfigDataType = '';
  
  public $patchDeployment;
  public $percentComplete;
  protected $rolloutType = PatchRollout::class;
  protected $rolloutDataType = '';
  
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
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDryRun($dryRun)
  {
    $this->dryRun = $dryRun;
  }
  
  public function getDryRun()
  {
    return $this->dryRun;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setInstanceDetailsSummary(PatchJobInstanceDetailsSummary $instanceDetailsSummary)
  {
    $this->instanceDetailsSummary = $instanceDetailsSummary;
  }
  
  public function getInstanceDetailsSummary()
  {
    return $this->instanceDetailsSummary;
  }
  
  public function setInstanceFilter(PatchInstanceFilter $instanceFilter)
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
  
  public function setPatchConfig(PatchConfig $patchConfig)
  {
    $this->patchConfig = $patchConfig;
  }
  
  public function getPatchConfig()
  {
    return $this->patchConfig;
  }
  
  public function setPatchDeployment($patchDeployment)
  {
    $this->patchDeployment = $patchDeployment;
  }
  
  public function getPatchDeployment()
  {
    return $this->patchDeployment;
  }
  public function setPercentComplete($percentComplete)
  {
    $this->percentComplete = $percentComplete;
  }
  public function getPercentComplete()
  {
    return $this->percentComplete;
  }
  
  public function setRollout(PatchRollout $rollout)
  {
    $this->rollout = $rollout;
  }
  
  public function getRollout()
  {
    return $this->rollout;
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


class_alias(PatchJob::class, 'Google_Service_OSConfig_PatchJob');
