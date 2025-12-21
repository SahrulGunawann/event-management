<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickCommonDocumentDriveDocumentMetadata extends \Google\Model
{
  public const SCOPE_UNKNOWN_DOCUMENT_SCOPE = 'UNKNOWN_DOCUMENT_SCOPE';
  public const SCOPE_LIMITED = 'LIMITED';
  public const SCOPE_DASHER_DOMAIN_WITH_LINK = 'DASHER_DOMAIN_WITH_LINK';
  public const SCOPE_DASHER_DOMAIN = 'DASHER_DOMAIN';
  public const SCOPE_PUBLIC_WITH_LINK = 'PUBLIC_WITH_LINK';
  public const SCOPE_PUBLIC = 'PUBLIC';
  public const SCOPE_TEAM_DRIVE = 'TEAM_DRIVE';
  
  public $documentId;
  
  public $isPrivate;
  
  public $lastCommentTimeMs;
  
  public $lastEditTimeMs;
  
  public $lastModificationTimeMillis;
  
  public $lastUpdatedTimeMs;
  
  public $lastViewTimeMs;
  protected $ownerType = EnterpriseTopazSidekickCommonPerson::class;
  protected $ownerDataType = '';
  
  public $scope;

  
  public function setDocumentId($documentId)
  {
    $this->documentId = $documentId;
  }
  
  public function getDocumentId()
  {
    return $this->documentId;
  }
  
  public function setIsPrivate($isPrivate)
  {
    $this->isPrivate = $isPrivate;
  }
  
  public function getIsPrivate()
  {
    return $this->isPrivate;
  }
  
  public function setLastCommentTimeMs($lastCommentTimeMs)
  {
    $this->lastCommentTimeMs = $lastCommentTimeMs;
  }
  
  public function getLastCommentTimeMs()
  {
    return $this->lastCommentTimeMs;
  }
  
  public function setLastEditTimeMs($lastEditTimeMs)
  {
    $this->lastEditTimeMs = $lastEditTimeMs;
  }
  
  public function getLastEditTimeMs()
  {
    return $this->lastEditTimeMs;
  }
  
  public function setLastModificationTimeMillis($lastModificationTimeMillis)
  {
    $this->lastModificationTimeMillis = $lastModificationTimeMillis;
  }
  
  public function getLastModificationTimeMillis()
  {
    return $this->lastModificationTimeMillis;
  }
  
  public function setLastUpdatedTimeMs($lastUpdatedTimeMs)
  {
    $this->lastUpdatedTimeMs = $lastUpdatedTimeMs;
  }
  
  public function getLastUpdatedTimeMs()
  {
    return $this->lastUpdatedTimeMs;
  }
  
  public function setLastViewTimeMs($lastViewTimeMs)
  {
    $this->lastViewTimeMs = $lastViewTimeMs;
  }
  
  public function getLastViewTimeMs()
  {
    return $this->lastViewTimeMs;
  }
  
  public function setOwner(EnterpriseTopazSidekickCommonPerson $owner)
  {
    $this->owner = $owner;
  }
  
  public function getOwner()
  {
    return $this->owner;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(EnterpriseTopazSidekickCommonDocumentDriveDocumentMetadata::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickCommonDocumentDriveDocumentMetadata');
