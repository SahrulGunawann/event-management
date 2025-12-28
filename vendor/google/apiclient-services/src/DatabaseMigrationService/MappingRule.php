<?php


namespace Google\Service\DatabaseMigrationService;

class MappingRule extends \Google\Model
{
  
  public const RULE_SCOPE_DATABASE_ENTITY_TYPE_UNSPECIFIED = 'DATABASE_ENTITY_TYPE_UNSPECIFIED';
  
  public const RULE_SCOPE_DATABASE_ENTITY_TYPE_SCHEMA = 'DATABASE_ENTITY_TYPE_SCHEMA';
  
  public const RULE_SCOPE_DATABASE_ENTITY_TYPE_TABLE = 'DATABASE_ENTITY_TYPE_TABLE';
  
  public const RULE_SCOPE_DATABASE_ENTITY_TYPE_COLUMN = 'DATABASE_ENTITY_TYPE_COLUMN';
  
  public const RULE_SCOPE_DATABASE_ENTITY_TYPE_CONSTRAINT = 'DATABASE_ENTITY_TYPE_CONSTRAINT';
  
  public const RULE_SCOPE_DATABASE_ENTITY_TYPE_INDEX = 'DATABASE_ENTITY_TYPE_INDEX';
  
  public const RULE_SCOPE_DATABASE_ENTITY_TYPE_TRIGGER = 'DATABASE_ENTITY_TYPE_TRIGGER';
  
  public const RULE_SCOPE_DATABASE_ENTITY_TYPE_VIEW = 'DATABASE_ENTITY_TYPE_VIEW';
  
  public const RULE_SCOPE_DATABASE_ENTITY_TYPE_SEQUENCE = 'DATABASE_ENTITY_TYPE_SEQUENCE';
  
  public const RULE_SCOPE_DATABASE_ENTITY_TYPE_STORED_PROCEDURE = 'DATABASE_ENTITY_TYPE_STORED_PROCEDURE';
  
  public const RULE_SCOPE_DATABASE_ENTITY_TYPE_FUNCTION = 'DATABASE_ENTITY_TYPE_FUNCTION';
  
  public const RULE_SCOPE_DATABASE_ENTITY_TYPE_SYNONYM = 'DATABASE_ENTITY_TYPE_SYNONYM';
  
  public const RULE_SCOPE_DATABASE_ENTITY_TYPE_DATABASE_PACKAGE = 'DATABASE_ENTITY_TYPE_DATABASE_PACKAGE';
  
  public const RULE_SCOPE_DATABASE_ENTITY_TYPE_UDT = 'DATABASE_ENTITY_TYPE_UDT';
  
  public const RULE_SCOPE_DATABASE_ENTITY_TYPE_MATERIALIZED_VIEW = 'DATABASE_ENTITY_TYPE_MATERIALIZED_VIEW';
  
  public const RULE_SCOPE_DATABASE_ENTITY_TYPE_DATABASE = 'DATABASE_ENTITY_TYPE_DATABASE';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_DELETED = 'DELETED';
  protected $conditionalColumnSetValueType = ConditionalColumnSetValue::class;
  protected $conditionalColumnSetValueDataType = '';
  protected $convertRowidColumnType = ConvertRowIdToColumn::class;
  protected $convertRowidColumnDataType = '';
  
  public $displayName;
  protected $entityMoveType = EntityMove::class;
  protected $entityMoveDataType = '';
  protected $filterType = MappingRuleFilter::class;
  protected $filterDataType = '';
  protected $filterTableColumnsType = FilterTableColumns::class;
  protected $filterTableColumnsDataType = '';
  protected $multiColumnDataTypeChangeType = MultiColumnDatatypeChange::class;
  protected $multiColumnDataTypeChangeDataType = '';
  protected $multiEntityRenameType = MultiEntityRename::class;
  protected $multiEntityRenameDataType = '';
  
  public $name;
  
  public $revisionCreateTime;
  
  public $revisionId;
  
  public $ruleOrder;
  
  public $ruleScope;
  protected $setTablePrimaryKeyType = SetTablePrimaryKey::class;
  protected $setTablePrimaryKeyDataType = '';
  protected $singleColumnChangeType = SingleColumnChange::class;
  protected $singleColumnChangeDataType = '';
  protected $singleEntityRenameType = SingleEntityRename::class;
  protected $singleEntityRenameDataType = '';
  protected $singlePackageChangeType = SinglePackageChange::class;
  protected $singlePackageChangeDataType = '';
  protected $sourceSqlChangeType = SourceSqlChange::class;
  protected $sourceSqlChangeDataType = '';
  
  public $state;

  
  public function setConditionalColumnSetValue(ConditionalColumnSetValue $conditionalColumnSetValue)
  {
    $this->conditionalColumnSetValue = $conditionalColumnSetValue;
  }
  
  public function getConditionalColumnSetValue()
  {
    return $this->conditionalColumnSetValue;
  }
  
  public function setConvertRowidColumn(ConvertRowIdToColumn $convertRowidColumn)
  {
    $this->convertRowidColumn = $convertRowidColumn;
  }
  
  public function getConvertRowidColumn()
  {
    return $this->convertRowidColumn;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEntityMove(EntityMove $entityMove)
  {
    $this->entityMove = $entityMove;
  }
  
  public function getEntityMove()
  {
    return $this->entityMove;
  }
  
  public function setFilter(MappingRuleFilter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setFilterTableColumns(FilterTableColumns $filterTableColumns)
  {
    $this->filterTableColumns = $filterTableColumns;
  }
  
  public function getFilterTableColumns()
  {
    return $this->filterTableColumns;
  }
  
  public function setMultiColumnDataTypeChange(MultiColumnDatatypeChange $multiColumnDataTypeChange)
  {
    $this->multiColumnDataTypeChange = $multiColumnDataTypeChange;
  }
  
  public function getMultiColumnDataTypeChange()
  {
    return $this->multiColumnDataTypeChange;
  }
  
  public function setMultiEntityRename(MultiEntityRename $multiEntityRename)
  {
    $this->multiEntityRename = $multiEntityRename;
  }
  
  public function getMultiEntityRename()
  {
    return $this->multiEntityRename;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRevisionCreateTime($revisionCreateTime)
  {
    $this->revisionCreateTime = $revisionCreateTime;
  }
  
  public function getRevisionCreateTime()
  {
    return $this->revisionCreateTime;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setRuleOrder($ruleOrder)
  {
    $this->ruleOrder = $ruleOrder;
  }
  
  public function getRuleOrder()
  {
    return $this->ruleOrder;
  }
  
  public function setRuleScope($ruleScope)
  {
    $this->ruleScope = $ruleScope;
  }
  
  public function getRuleScope()
  {
    return $this->ruleScope;
  }
  
  public function setSetTablePrimaryKey(SetTablePrimaryKey $setTablePrimaryKey)
  {
    $this->setTablePrimaryKey = $setTablePrimaryKey;
  }
  
  public function getSetTablePrimaryKey()
  {
    return $this->setTablePrimaryKey;
  }
  
  public function setSingleColumnChange(SingleColumnChange $singleColumnChange)
  {
    $this->singleColumnChange = $singleColumnChange;
  }
  
  public function getSingleColumnChange()
  {
    return $this->singleColumnChange;
  }
  
  public function setSingleEntityRename(SingleEntityRename $singleEntityRename)
  {
    $this->singleEntityRename = $singleEntityRename;
  }
  
  public function getSingleEntityRename()
  {
    return $this->singleEntityRename;
  }
  
  public function setSinglePackageChange(SinglePackageChange $singlePackageChange)
  {
    $this->singlePackageChange = $singlePackageChange;
  }
  
  public function getSinglePackageChange()
  {
    return $this->singlePackageChange;
  }
  
  public function setSourceSqlChange(SourceSqlChange $sourceSqlChange)
  {
    $this->sourceSqlChange = $sourceSqlChange;
  }
  
  public function getSourceSqlChange()
  {
    return $this->sourceSqlChange;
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


class_alias(MappingRule::class, 'Google_Service_DatabaseMigrationService_MappingRule');
