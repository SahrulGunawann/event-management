<?php


namespace Google\Service\OSConfig;

class OSPolicy extends \Google\Collection
{
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_VALIDATION = 'VALIDATION';
  
  public const MODE_ENFORCEMENT = 'ENFORCEMENT';
  protected $collection_key = 'resourceGroups';
  
  public $allowNoResourceGroupMatch;
  
  public $description;
  
  public $id;
  
  public $mode;
  protected $resourceGroupsType = OSPolicyResourceGroup::class;
  protected $resourceGroupsDataType = 'array';

  
  public function setAllowNoResourceGroupMatch($allowNoResourceGroupMatch)
  {
    $this->allowNoResourceGroupMatch = $allowNoResourceGroupMatch;
  }
  
  public function getAllowNoResourceGroupMatch()
  {
    return $this->allowNoResourceGroupMatch;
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
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setResourceGroups($resourceGroups)
  {
    $this->resourceGroups = $resourceGroups;
  }
  
  public function getResourceGroups()
  {
    return $this->resourceGroups;
  }
}


class_alias(OSPolicy::class, 'Google_Service_OSConfig_OSPolicy');
