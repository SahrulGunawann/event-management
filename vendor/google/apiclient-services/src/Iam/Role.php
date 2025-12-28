<?php


namespace Google\Service\Iam;

class Role extends \Google\Collection
{
  protected $collection_key = 'includedPermissions';
  
  public $deleted;
  
  public $description;
  
  public $etag;
  
  public $includedPermissions;
  
  public $name;
  
  public $stage;
  
  public $title;

  
  public function setDeleted($deleted)
  {
    $this->deleted = $deleted;
  }
  
  public function getDeleted()
  {
    return $this->deleted;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setIncludedPermissions($includedPermissions)
  {
    $this->includedPermissions = $includedPermissions;
  }
  
  public function getIncludedPermissions()
  {
    return $this->includedPermissions;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStage($stage)
  {
    $this->stage = $stage;
  }
  
  public function getStage()
  {
    return $this->stage;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(Role::class, 'Google_Service_Iam_Role');
