<?php


namespace Google\Service\BackupforGKE;

class ResourceFilter extends \Google\Collection
{
  protected $collection_key = 'namespaces';
  protected $groupKindsType = GroupKind::class;
  protected $groupKindsDataType = 'array';
  
  public $jsonPath;
  
  public $namespaces;

  
  public function setGroupKinds($groupKinds)
  {
    $this->groupKinds = $groupKinds;
  }
  
  public function getGroupKinds()
  {
    return $this->groupKinds;
  }
  
  public function setJsonPath($jsonPath)
  {
    $this->jsonPath = $jsonPath;
  }
  
  public function getJsonPath()
  {
    return $this->jsonPath;
  }
  
  public function setNamespaces($namespaces)
  {
    $this->namespaces = $namespaces;
  }
  
  public function getNamespaces()
  {
    return $this->namespaces;
  }
}


class_alias(ResourceFilter::class, 'Google_Service_BackupforGKE_ResourceFilter');
