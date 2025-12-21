<?php


namespace Google\Service\BigtableAdmin;

class ColumnFamily extends \Google\Model
{
  protected $gcRuleType = GcRule::class;
  protected $gcRuleDataType = '';
  protected $statsType = ColumnFamilyStats::class;
  protected $statsDataType = '';
  protected $valueTypeType = Type::class;
  protected $valueTypeDataType = '';

  
  public function setGcRule(GcRule $gcRule)
  {
    $this->gcRule = $gcRule;
  }
  
  public function getGcRule()
  {
    return $this->gcRule;
  }
  
  public function setStats(ColumnFamilyStats $stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
  }
  
  public function setValueType(Type $valueType)
  {
    $this->valueType = $valueType;
  }
  
  public function getValueType()
  {
    return $this->valueType;
  }
}


class_alias(ColumnFamily::class, 'Google_Service_BigtableAdmin_ColumnFamily');
