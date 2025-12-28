<?php


namespace Google\Service\Networkconnectivity;

class InternalRange extends \Google\Collection
{
  
  public const PEERING_PEERING_UNSPECIFIED = 'PEERING_UNSPECIFIED';
  
  public const PEERING_FOR_SELF = 'FOR_SELF';
  
  public const PEERING_FOR_PEER = 'FOR_PEER';
  
  public const PEERING_NOT_SHARED = 'NOT_SHARED';
  
  public const USAGE_USAGE_UNSPECIFIED = 'USAGE_UNSPECIFIED';
  
  public const USAGE_FOR_VPC = 'FOR_VPC';
  
  public const USAGE_EXTERNAL_TO_VPC = 'EXTERNAL_TO_VPC';
  
  public const USAGE_FOR_MIGRATION = 'FOR_MIGRATION';
  protected $collection_key = 'users';
  protected $allocationOptionsType = AllocationOptions::class;
  protected $allocationOptionsDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $excludeCidrRanges;
  
  public $immutable;
  
  public $ipCidrRange;
  
  public $labels;
  protected $migrationType = Migration::class;
  protected $migrationDataType = '';
  
  public $name;
  
  public $network;
  
  public $overlaps;
  
  public $peering;
  
  public $prefixLength;
  
  public $targetCidrRange;
  
  public $updateTime;
  
  public $usage;
  
  public $users;

  
  public function setAllocationOptions(AllocationOptions $allocationOptions)
  {
    $this->allocationOptions = $allocationOptions;
  }
  
  public function getAllocationOptions()
  {
    return $this->allocationOptions;
  }
  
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
  
  public function setExcludeCidrRanges($excludeCidrRanges)
  {
    $this->excludeCidrRanges = $excludeCidrRanges;
  }
  
  public function getExcludeCidrRanges()
  {
    return $this->excludeCidrRanges;
  }
  
  public function setImmutable($immutable)
  {
    $this->immutable = $immutable;
  }
  
  public function getImmutable()
  {
    return $this->immutable;
  }
  
  public function setIpCidrRange($ipCidrRange)
  {
    $this->ipCidrRange = $ipCidrRange;
  }
  
  public function getIpCidrRange()
  {
    return $this->ipCidrRange;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMigration(Migration $migration)
  {
    $this->migration = $migration;
  }
  
  public function getMigration()
  {
    return $this->migration;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setOverlaps($overlaps)
  {
    $this->overlaps = $overlaps;
  }
  
  public function getOverlaps()
  {
    return $this->overlaps;
  }
  
  public function setPeering($peering)
  {
    $this->peering = $peering;
  }
  
  public function getPeering()
  {
    return $this->peering;
  }
  
  public function setPrefixLength($prefixLength)
  {
    $this->prefixLength = $prefixLength;
  }
  
  public function getPrefixLength()
  {
    return $this->prefixLength;
  }
  
  public function setTargetCidrRange($targetCidrRange)
  {
    $this->targetCidrRange = $targetCidrRange;
  }
  
  public function getTargetCidrRange()
  {
    return $this->targetCidrRange;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUsage($usage)
  {
    $this->usage = $usage;
  }
  
  public function getUsage()
  {
    return $this->usage;
  }
  
  public function setUsers($users)
  {
    $this->users = $users;
  }
  
  public function getUsers()
  {
    return $this->users;
  }
}


class_alias(InternalRange::class, 'Google_Service_Networkconnectivity_InternalRange');
