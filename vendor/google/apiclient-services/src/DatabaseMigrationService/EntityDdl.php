<?php


namespace Google\Service\DatabaseMigrationService;

class EntityDdl extends \Google\Collection
{
  
  public const DDL_KIND_DDL_KIND_UNSPECIFIED = 'DDL_KIND_UNSPECIFIED';
  
  public const DDL_KIND_SOURCE = 'SOURCE';
  
  public const DDL_KIND_DETERMINISTIC = 'DETERMINISTIC';
  
  public const DDL_KIND_AI = 'AI';
  
  public const DDL_KIND_USER_EDIT = 'USER_EDIT';
  
  public const EDITED_DDL_KIND_DDL_KIND_UNSPECIFIED = 'DDL_KIND_UNSPECIFIED';
  
  public const EDITED_DDL_KIND_SOURCE = 'SOURCE';
  
  public const EDITED_DDL_KIND_DETERMINISTIC = 'DETERMINISTIC';
  
  public const EDITED_DDL_KIND_AI = 'AI';
  
  public const EDITED_DDL_KIND_USER_EDIT = 'USER_EDIT';
  
  public const ENTITY_TYPE_DATABASE_ENTITY_TYPE_UNSPECIFIED = 'DATABASE_ENTITY_TYPE_UNSPECIFIED';
  
  public const ENTITY_TYPE_DATABASE_ENTITY_TYPE_SCHEMA = 'DATABASE_ENTITY_TYPE_SCHEMA';
  
  public const ENTITY_TYPE_DATABASE_ENTITY_TYPE_TABLE = 'DATABASE_ENTITY_TYPE_TABLE';
  
  public const ENTITY_TYPE_DATABASE_ENTITY_TYPE_COLUMN = 'DATABASE_ENTITY_TYPE_COLUMN';
  
  public const ENTITY_TYPE_DATABASE_ENTITY_TYPE_CONSTRAINT = 'DATABASE_ENTITY_TYPE_CONSTRAINT';
  
  public const ENTITY_TYPE_DATABASE_ENTITY_TYPE_INDEX = 'DATABASE_ENTITY_TYPE_INDEX';
  
  public const ENTITY_TYPE_DATABASE_ENTITY_TYPE_TRIGGER = 'DATABASE_ENTITY_TYPE_TRIGGER';
  
  public const ENTITY_TYPE_DATABASE_ENTITY_TYPE_VIEW = 'DATABASE_ENTITY_TYPE_VIEW';
  
  public const ENTITY_TYPE_DATABASE_ENTITY_TYPE_SEQUENCE = 'DATABASE_ENTITY_TYPE_SEQUENCE';
  
  public const ENTITY_TYPE_DATABASE_ENTITY_TYPE_STORED_PROCEDURE = 'DATABASE_ENTITY_TYPE_STORED_PROCEDURE';
  
  public const ENTITY_TYPE_DATABASE_ENTITY_TYPE_FUNCTION = 'DATABASE_ENTITY_TYPE_FUNCTION';
  
  public const ENTITY_TYPE_DATABASE_ENTITY_TYPE_SYNONYM = 'DATABASE_ENTITY_TYPE_SYNONYM';
  
  public const ENTITY_TYPE_DATABASE_ENTITY_TYPE_DATABASE_PACKAGE = 'DATABASE_ENTITY_TYPE_DATABASE_PACKAGE';
  
  public const ENTITY_TYPE_DATABASE_ENTITY_TYPE_UDT = 'DATABASE_ENTITY_TYPE_UDT';
  
  public const ENTITY_TYPE_DATABASE_ENTITY_TYPE_MATERIALIZED_VIEW = 'DATABASE_ENTITY_TYPE_MATERIALIZED_VIEW';
  
  public const ENTITY_TYPE_DATABASE_ENTITY_TYPE_DATABASE = 'DATABASE_ENTITY_TYPE_DATABASE';
  protected $collection_key = 'issueId';
  
  public $ddl;
  
  public $ddlKind;
  
  public $ddlType;
  
  public $editedDdlKind;
  
  public $entity;
  
  public $entityType;
  
  public $issueId;

  
  public function setDdl($ddl)
  {
    $this->ddl = $ddl;
  }
  
  public function getDdl()
  {
    return $this->ddl;
  }
  
  public function setDdlKind($ddlKind)
  {
    $this->ddlKind = $ddlKind;
  }
  
  public function getDdlKind()
  {
    return $this->ddlKind;
  }
  
  public function setDdlType($ddlType)
  {
    $this->ddlType = $ddlType;
  }
  
  public function getDdlType()
  {
    return $this->ddlType;
  }
  
  public function setEditedDdlKind($editedDdlKind)
  {
    $this->editedDdlKind = $editedDdlKind;
  }
  
  public function getEditedDdlKind()
  {
    return $this->editedDdlKind;
  }
  
  public function setEntity($entity)
  {
    $this->entity = $entity;
  }
  
  public function getEntity()
  {
    return $this->entity;
  }
  
  public function setEntityType($entityType)
  {
    $this->entityType = $entityType;
  }
  
  public function getEntityType()
  {
    return $this->entityType;
  }
  
  public function setIssueId($issueId)
  {
    $this->issueId = $issueId;
  }
  
  public function getIssueId()
  {
    return $this->issueId;
  }
}


class_alias(EntityDdl::class, 'Google_Service_DatabaseMigrationService_EntityDdl');
