<?php


namespace Google\Service\TagManager;

class Variable extends \Google\Collection
{
  protected $collection_key = 'parameter';
  
  public $accountId;
  
  public $containerId;
  
  public $disablingTriggerId;
  
  public $enablingTriggerId;
  
  public $fingerprint;
  protected $formatValueType = VariableFormatValue::class;
  protected $formatValueDataType = '';
  
  public $name;
  
  public $notes;
  protected $parameterType = Parameter::class;
  protected $parameterDataType = 'array';
  
  public $parentFolderId;
  
  public $path;
  
  public $scheduleEndMs;
  
  public $scheduleStartMs;
  
  public $tagManagerUrl;
  
  public $type;
  
  public $variableId;
  
  public $workspaceId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setContainerId($containerId)
  {
    $this->containerId = $containerId;
  }
  
  public function getContainerId()
  {
    return $this->containerId;
  }
  
  public function setDisablingTriggerId($disablingTriggerId)
  {
    $this->disablingTriggerId = $disablingTriggerId;
  }
  
  public function getDisablingTriggerId()
  {
    return $this->disablingTriggerId;
  }
  
  public function setEnablingTriggerId($enablingTriggerId)
  {
    $this->enablingTriggerId = $enablingTriggerId;
  }
  
  public function getEnablingTriggerId()
  {
    return $this->enablingTriggerId;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setFormatValue(VariableFormatValue $formatValue)
  {
    $this->formatValue = $formatValue;
  }
  
  public function getFormatValue()
  {
    return $this->formatValue;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotes($notes)
  {
    $this->notes = $notes;
  }
  
  public function getNotes()
  {
    return $this->notes;
  }
  
  public function setParameter($parameter)
  {
    $this->parameter = $parameter;
  }
  
  public function getParameter()
  {
    return $this->parameter;
  }
  
  public function setParentFolderId($parentFolderId)
  {
    $this->parentFolderId = $parentFolderId;
  }
  
  public function getParentFolderId()
  {
    return $this->parentFolderId;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setScheduleEndMs($scheduleEndMs)
  {
    $this->scheduleEndMs = $scheduleEndMs;
  }
  
  public function getScheduleEndMs()
  {
    return $this->scheduleEndMs;
  }
  
  public function setScheduleStartMs($scheduleStartMs)
  {
    $this->scheduleStartMs = $scheduleStartMs;
  }
  
  public function getScheduleStartMs()
  {
    return $this->scheduleStartMs;
  }
  
  public function setTagManagerUrl($tagManagerUrl)
  {
    $this->tagManagerUrl = $tagManagerUrl;
  }
  
  public function getTagManagerUrl()
  {
    return $this->tagManagerUrl;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVariableId($variableId)
  {
    $this->variableId = $variableId;
  }
  
  public function getVariableId()
  {
    return $this->variableId;
  }
  
  public function setWorkspaceId($workspaceId)
  {
    $this->workspaceId = $workspaceId;
  }
  
  public function getWorkspaceId()
  {
    return $this->workspaceId;
  }
}


class_alias(Variable::class, 'Google_Service_TagManager_Variable');
