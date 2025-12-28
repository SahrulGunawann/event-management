<?php


namespace Google\Service\Sheets;

class PivotGroup extends \Google\Collection
{
  
  public const SORT_ORDER_SORT_ORDER_UNSPECIFIED = 'SORT_ORDER_UNSPECIFIED';
  
  public const SORT_ORDER_ASCENDING = 'ASCENDING';
  
  public const SORT_ORDER_DESCENDING = 'DESCENDING';
  protected $collection_key = 'valueMetadata';
  protected $dataSourceColumnReferenceType = DataSourceColumnReference::class;
  protected $dataSourceColumnReferenceDataType = '';
  protected $groupLimitType = PivotGroupLimit::class;
  protected $groupLimitDataType = '';
  protected $groupRuleType = PivotGroupRule::class;
  protected $groupRuleDataType = '';
  
  public $label;
  
  public $repeatHeadings;
  
  public $showTotals;
  
  public $sortOrder;
  
  public $sourceColumnOffset;
  protected $valueBucketType = PivotGroupSortValueBucket::class;
  protected $valueBucketDataType = '';
  protected $valueMetadataType = PivotGroupValueMetadata::class;
  protected $valueMetadataDataType = 'array';

  
  public function setDataSourceColumnReference(DataSourceColumnReference $dataSourceColumnReference)
  {
    $this->dataSourceColumnReference = $dataSourceColumnReference;
  }
  
  public function getDataSourceColumnReference()
  {
    return $this->dataSourceColumnReference;
  }
  
  public function setGroupLimit(PivotGroupLimit $groupLimit)
  {
    $this->groupLimit = $groupLimit;
  }
  
  public function getGroupLimit()
  {
    return $this->groupLimit;
  }
  
  public function setGroupRule(PivotGroupRule $groupRule)
  {
    $this->groupRule = $groupRule;
  }
  
  public function getGroupRule()
  {
    return $this->groupRule;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setRepeatHeadings($repeatHeadings)
  {
    $this->repeatHeadings = $repeatHeadings;
  }
  
  public function getRepeatHeadings()
  {
    return $this->repeatHeadings;
  }
  
  public function setShowTotals($showTotals)
  {
    $this->showTotals = $showTotals;
  }
  
  public function getShowTotals()
  {
    return $this->showTotals;
  }
  
  public function setSortOrder($sortOrder)
  {
    $this->sortOrder = $sortOrder;
  }
  
  public function getSortOrder()
  {
    return $this->sortOrder;
  }
  
  public function setSourceColumnOffset($sourceColumnOffset)
  {
    $this->sourceColumnOffset = $sourceColumnOffset;
  }
  
  public function getSourceColumnOffset()
  {
    return $this->sourceColumnOffset;
  }
  
  public function setValueBucket(PivotGroupSortValueBucket $valueBucket)
  {
    $this->valueBucket = $valueBucket;
  }
  
  public function getValueBucket()
  {
    return $this->valueBucket;
  }
  
  public function setValueMetadata($valueMetadata)
  {
    $this->valueMetadata = $valueMetadata;
  }
  
  public function getValueMetadata()
  {
    return $this->valueMetadata;
  }
}


class_alias(PivotGroup::class, 'Google_Service_Sheets_PivotGroup');
