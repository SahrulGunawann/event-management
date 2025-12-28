<?php


namespace Google\Service\CloudDebugger;

class Debuggee extends \Google\Collection
{
  protected $collection_key = 'sourceContexts';
  
  public $agentVersion;
  
  public $canaryMode;
  
  public $description;
  protected $extSourceContextsType = ExtendedSourceContext::class;
  protected $extSourceContextsDataType = 'array';
  
  public $id;
  
  public $isDisabled;
  
  public $isInactive;
  
  public $labels;
  
  public $project;
  protected $sourceContextsType = SourceContext::class;
  protected $sourceContextsDataType = 'array';
  protected $statusType = StatusMessage::class;
  protected $statusDataType = '';
  
  public $uniquifier;

  
  public function setAgentVersion($agentVersion)
  {
    $this->agentVersion = $agentVersion;
  }
  
  public function getAgentVersion()
  {
    return $this->agentVersion;
  }
  
  public function setCanaryMode($canaryMode)
  {
    $this->canaryMode = $canaryMode;
  }
  
  public function getCanaryMode()
  {
    return $this->canaryMode;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExtSourceContexts($extSourceContexts)
  {
    $this->extSourceContexts = $extSourceContexts;
  }
  
  public function getExtSourceContexts()
  {
    return $this->extSourceContexts;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIsDisabled($isDisabled)
  {
    $this->isDisabled = $isDisabled;
  }
  
  public function getIsDisabled()
  {
    return $this->isDisabled;
  }
  
  public function setIsInactive($isInactive)
  {
    $this->isInactive = $isInactive;
  }
  
  public function getIsInactive()
  {
    return $this->isInactive;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
  
  public function setSourceContexts($sourceContexts)
  {
    $this->sourceContexts = $sourceContexts;
  }
  
  public function getSourceContexts()
  {
    return $this->sourceContexts;
  }
  
  public function setStatus(StatusMessage $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setUniquifier($uniquifier)
  {
    $this->uniquifier = $uniquifier;
  }
  
  public function getUniquifier()
  {
    return $this->uniquifier;
  }
}


class_alias(Debuggee::class, 'Google_Service_CloudDebugger_Debuggee');
