<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3Processor extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_ENABLING = 'ENABLING';
  
  public const STATE_DISABLING = 'DISABLING';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DELETING = 'DELETING';
  protected $collection_key = 'processorVersionAliases';
  
  public $activeSchemaVersion;
  
  public $createTime;
  
  public $defaultProcessorVersion;
  
  public $displayName;
  
  public $kmsKeyName;
  
  public $name;
  
  public $processEndpoint;
  protected $processorVersionAliasesType = GoogleCloudDocumentaiUiv1beta3ProcessorVersionAlias::class;
  protected $processorVersionAliasesDataType = 'array';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $state;
  
  public $type;

  
  public function setActiveSchemaVersion($activeSchemaVersion)
  {
    $this->activeSchemaVersion = $activeSchemaVersion;
  }
  
  public function getActiveSchemaVersion()
  {
    return $this->activeSchemaVersion;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDefaultProcessorVersion($defaultProcessorVersion)
  {
    $this->defaultProcessorVersion = $defaultProcessorVersion;
  }
  
  public function getDefaultProcessorVersion()
  {
    return $this->defaultProcessorVersion;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProcessEndpoint($processEndpoint)
  {
    $this->processEndpoint = $processEndpoint;
  }
  
  public function getProcessEndpoint()
  {
    return $this->processEndpoint;
  }
  
  public function setProcessorVersionAliases($processorVersionAliases)
  {
    $this->processorVersionAliases = $processorVersionAliases;
  }
  
  public function getProcessorVersionAliases()
  {
    return $this->processorVersionAliases;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3Processor::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3Processor');
