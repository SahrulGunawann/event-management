<?php


namespace Google\Service\Vault;

class Matter extends \Google\Collection
{
  
  public const MATTER_REGION_MATTER_REGION_UNSPECIFIED = 'MATTER_REGION_UNSPECIFIED';
  
  public const MATTER_REGION_ANY = 'ANY';
  
  public const MATTER_REGION_US = 'US';
  
  public const MATTER_REGION_EUROPE = 'EUROPE';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_OPEN = 'OPEN';
  
  public const STATE_CLOSED = 'CLOSED';
  
  public const STATE_DELETED = 'DELETED';
  protected $collection_key = 'matterPermissions';
  
  public $description;
  
  public $matterId;
  protected $matterPermissionsType = MatterPermission::class;
  protected $matterPermissionsDataType = 'array';
  
  public $matterRegion;
  
  public $name;
  
  public $state;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setMatterId($matterId)
  {
    $this->matterId = $matterId;
  }
  
  public function getMatterId()
  {
    return $this->matterId;
  }
  
  public function setMatterPermissions($matterPermissions)
  {
    $this->matterPermissions = $matterPermissions;
  }
  
  public function getMatterPermissions()
  {
    return $this->matterPermissions;
  }
  
  public function setMatterRegion($matterRegion)
  {
    $this->matterRegion = $matterRegion;
  }
  
  public function getMatterRegion()
  {
    return $this->matterRegion;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Matter::class, 'Google_Service_Vault_Matter');
