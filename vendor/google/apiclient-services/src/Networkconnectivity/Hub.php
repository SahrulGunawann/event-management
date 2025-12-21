<?php


namespace Google\Service\Networkconnectivity;

class Hub extends \Google\Collection
{
  
  public const POLICY_MODE_POLICY_MODE_UNSPECIFIED = 'POLICY_MODE_UNSPECIFIED';
  
  public const POLICY_MODE_PRESET = 'PRESET';
  
  public const PRESET_TOPOLOGY_PRESET_TOPOLOGY_UNSPECIFIED = 'PRESET_TOPOLOGY_UNSPECIFIED';
  
  public const PRESET_TOPOLOGY_MESH = 'MESH';
  
  public const PRESET_TOPOLOGY_STAR = 'STAR';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ACCEPTING = 'ACCEPTING';
  
  public const STATE_REJECTING = 'REJECTING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_OBSOLETE = 'OBSOLETE';
  
  public const STATE_FAILED = 'FAILED';
  protected $collection_key = 'routingVpcs';
  
  public $createTime;
  
  public $description;
  
  public $exportPsc;
  
  public $labels;
  
  public $name;
  
  public $policyMode;
  
  public $presetTopology;
  
  public $routeTables;
  protected $routingVpcsType = RoutingVPC::class;
  protected $routingVpcsDataType = 'array';
  protected $spokeSummaryType = SpokeSummary::class;
  protected $spokeSummaryDataType = '';
  
  public $state;
  
  public $uniqueId;
  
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
  
  public function setExportPsc($exportPsc)
  {
    $this->exportPsc = $exportPsc;
  }
  
  public function getExportPsc()
  {
    return $this->exportPsc;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPolicyMode($policyMode)
  {
    $this->policyMode = $policyMode;
  }
  
  public function getPolicyMode()
  {
    return $this->policyMode;
  }
  
  public function setPresetTopology($presetTopology)
  {
    $this->presetTopology = $presetTopology;
  }
  
  public function getPresetTopology()
  {
    return $this->presetTopology;
  }
  
  public function setRouteTables($routeTables)
  {
    $this->routeTables = $routeTables;
  }
  
  public function getRouteTables()
  {
    return $this->routeTables;
  }
  
  public function setRoutingVpcs($routingVpcs)
  {
    $this->routingVpcs = $routingVpcs;
  }
  
  public function getRoutingVpcs()
  {
    return $this->routingVpcs;
  }
  
  public function setSpokeSummary(SpokeSummary $spokeSummary)
  {
    $this->spokeSummary = $spokeSummary;
  }
  
  public function getSpokeSummary()
  {
    return $this->spokeSummary;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUniqueId($uniqueId)
  {
    $this->uniqueId = $uniqueId;
  }
  
  public function getUniqueId()
  {
    return $this->uniqueId;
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


class_alias(Hub::class, 'Google_Service_Networkconnectivity_Hub');
