<?php


namespace Google\Service\TagManager;

class Zone extends \Google\Collection
{
  protected $collection_key = 'childContainer';
  
  public $accountId;
  protected $boundaryType = ZoneBoundary::class;
  protected $boundaryDataType = '';
  protected $childContainerType = ZoneChildContainer::class;
  protected $childContainerDataType = 'array';
  
  public $containerId;
  
  public $fingerprint;
  
  public $name;
  
  public $notes;
  
  public $path;
  
  public $tagManagerUrl;
  protected $typeRestrictionType = ZoneTypeRestriction::class;
  protected $typeRestrictionDataType = '';
  
  public $workspaceId;
  
  public $zoneId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setBoundary(ZoneBoundary $boundary)
  {
    $this->boundary = $boundary;
  }
  
  public function getBoundary()
  {
    return $this->boundary;
  }
  
  public function setChildContainer($childContainer)
  {
    $this->childContainer = $childContainer;
  }
  
  public function getChildContainer()
  {
    return $this->childContainer;
  }
  
  public function setContainerId($containerId)
  {
    $this->containerId = $containerId;
  }
  
  public function getContainerId()
  {
    return $this->containerId;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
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
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setTagManagerUrl($tagManagerUrl)
  {
    $this->tagManagerUrl = $tagManagerUrl;
  }
  
  public function getTagManagerUrl()
  {
    return $this->tagManagerUrl;
  }
  
  public function setTypeRestriction(ZoneTypeRestriction $typeRestriction)
  {
    $this->typeRestriction = $typeRestriction;
  }
  
  public function getTypeRestriction()
  {
    return $this->typeRestriction;
  }
  
  public function setWorkspaceId($workspaceId)
  {
    $this->workspaceId = $workspaceId;
  }
  
  public function getWorkspaceId()
  {
    return $this->workspaceId;
  }
  
  public function setZoneId($zoneId)
  {
    $this->zoneId = $zoneId;
  }
  
  public function getZoneId()
  {
    return $this->zoneId;
  }
}


class_alias(Zone::class, 'Google_Service_TagManager_Zone');
