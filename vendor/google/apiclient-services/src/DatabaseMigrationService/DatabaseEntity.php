<?php


namespace Google\Service\DatabaseMigrationService;

class DatabaseEntity extends \Google\Collection
{
  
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
  
  public const TREE_TREE_TYPE_UNSPECIFIED = 'TREE_TYPE_UNSPECIFIED';
  
  public const TREE_SOURCE = 'SOURCE';
  
  public const TREE_DRAFT = 'DRAFT';
  
  public const TREE_DESTINATION = 'DESTINATION';
  protected $collection_key = 'mappings';
  protected $databaseType = DatabaseInstanceEntity::class;
  protected $databaseDataType = '';
  protected $databaseFunctionType = FunctionEntity::class;
  protected $databaseFunctionDataType = '';
  protected $databasePackageType = PackageEntity::class;
  protected $databasePackageDataType = '';
  protected $entityDdlType = EntityDdl::class;
  protected $entityDdlDataType = 'array';
  
  public $entityType;
  protected $issuesType = EntityIssue::class;
  protected $issuesDataType = 'array';
  protected $mappingsType = EntityMapping::class;
  protected $mappingsDataType = 'array';
  protected $materializedViewType = MaterializedViewEntity::class;
  protected $materializedViewDataType = '';
  
  public $parentEntity;
  protected $schemaType = SchemaEntity::class;
  protected $schemaDataType = '';
  protected $sequenceType = SequenceEntity::class;
  protected $sequenceDataType = '';
  
  public $shortName;
  protected $storedProcedureType = StoredProcedureEntity::class;
  protected $storedProcedureDataType = '';
  protected $synonymType = SynonymEntity::class;
  protected $synonymDataType = '';
  protected $tableType = TableEntity::class;
  protected $tableDataType = '';
  
  public $tree;
  protected $udtType = UDTEntity::class;
  protected $udtDataType = '';
  protected $viewType = ViewEntity::class;
  protected $viewDataType = '';

  
  public function setDatabase(DatabaseInstanceEntity $database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setDatabaseFunction(FunctionEntity $databaseFunction)
  {
    $this->databaseFunction = $databaseFunction;
  }
  
  public function getDatabaseFunction()
  {
    return $this->databaseFunction;
  }
  
  public function setDatabasePackage(PackageEntity $databasePackage)
  {
    $this->databasePackage = $databasePackage;
  }
  
  public function getDatabasePackage()
  {
    return $this->databasePackage;
  }
  
  public function setEntityDdl($entityDdl)
  {
    $this->entityDdl = $entityDdl;
  }
  
  public function getEntityDdl()
  {
    return $this->entityDdl;
  }
  
  public function setEntityType($entityType)
  {
    $this->entityType = $entityType;
  }
  
  public function getEntityType()
  {
    return $this->entityType;
  }
  
  public function setIssues($issues)
  {
    $this->issues = $issues;
  }
  
  public function getIssues()
  {
    return $this->issues;
  }
  
  public function setMappings($mappings)
  {
    $this->mappings = $mappings;
  }
  
  public function getMappings()
  {
    return $this->mappings;
  }
  
  public function setMaterializedView(MaterializedViewEntity $materializedView)
  {
    $this->materializedView = $materializedView;
  }
  
  public function getMaterializedView()
  {
    return $this->materializedView;
  }
  
  public function setParentEntity($parentEntity)
  {
    $this->parentEntity = $parentEntity;
  }
  
  public function getParentEntity()
  {
    return $this->parentEntity;
  }
  
  public function setSchema(SchemaEntity $schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
  
  public function setSequence(SequenceEntity $sequence)
  {
    $this->sequence = $sequence;
  }
  
  public function getSequence()
  {
    return $this->sequence;
  }
  
  public function setShortName($shortName)
  {
    $this->shortName = $shortName;
  }
  
  public function getShortName()
  {
    return $this->shortName;
  }
  
  public function setStoredProcedure(StoredProcedureEntity $storedProcedure)
  {
    $this->storedProcedure = $storedProcedure;
  }
  
  public function getStoredProcedure()
  {
    return $this->storedProcedure;
  }
  
  public function setSynonym(SynonymEntity $synonym)
  {
    $this->synonym = $synonym;
  }
  
  public function getSynonym()
  {
    return $this->synonym;
  }
  
  public function setTable(TableEntity $table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
  
  public function setTree($tree)
  {
    $this->tree = $tree;
  }
  
  public function getTree()
  {
    return $this->tree;
  }
  
  public function setUdt(UDTEntity $udt)
  {
    $this->udt = $udt;
  }
  
  public function getUdt()
  {
    return $this->udt;
  }
  
  public function setView(ViewEntity $view)
  {
    $this->view = $view;
  }
  
  public function getView()
  {
    return $this->view;
  }
}


class_alias(DatabaseEntity::class, 'Google_Service_DatabaseMigrationService_DatabaseEntity');
