<?php


namespace Google\Service\Spanner;

class Metric extends \Google\Model
{
  
  public const AGGREGATION_AGGREGATION_UNSPECIFIED = 'AGGREGATION_UNSPECIFIED';
  
  public const AGGREGATION_MAX = 'MAX';
  
  public const AGGREGATION_SUM = 'SUM';
  
  public $aggregation;
  protected $categoryType = LocalizedString::class;
  protected $categoryDataType = '';
  protected $derivedType = DerivedMetric::class;
  protected $derivedDataType = '';
  protected $displayLabelType = LocalizedString::class;
  protected $displayLabelDataType = '';
  
  public $hasNonzeroData;
  
  public $hotValue;
  protected $indexedHotKeysType = IndexedHotKey::class;
  protected $indexedHotKeysDataType = 'map';
  protected $indexedKeyRangeInfosType = IndexedKeyRangeInfos::class;
  protected $indexedKeyRangeInfosDataType = 'map';
  protected $infoType = LocalizedString::class;
  protected $infoDataType = '';
  protected $matrixType = MetricMatrix::class;
  protected $matrixDataType = '';
  protected $unitType = LocalizedString::class;
  protected $unitDataType = '';
  
  public $visible;

  
  public function setAggregation($aggregation)
  {
    $this->aggregation = $aggregation;
  }
  
  public function getAggregation()
  {
    return $this->aggregation;
  }
  
  public function setCategory(LocalizedString $category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setDerived(DerivedMetric $derived)
  {
    $this->derived = $derived;
  }
  
  public function getDerived()
  {
    return $this->derived;
  }
  
  public function setDisplayLabel(LocalizedString $displayLabel)
  {
    $this->displayLabel = $displayLabel;
  }
  
  public function getDisplayLabel()
  {
    return $this->displayLabel;
  }
  
  public function setHasNonzeroData($hasNonzeroData)
  {
    $this->hasNonzeroData = $hasNonzeroData;
  }
  
  public function getHasNonzeroData()
  {
    return $this->hasNonzeroData;
  }
  
  public function setHotValue($hotValue)
  {
    $this->hotValue = $hotValue;
  }
  
  public function getHotValue()
  {
    return $this->hotValue;
  }
  
  public function setIndexedHotKeys($indexedHotKeys)
  {
    $this->indexedHotKeys = $indexedHotKeys;
  }
  
  public function getIndexedHotKeys()
  {
    return $this->indexedHotKeys;
  }
  
  public function setIndexedKeyRangeInfos($indexedKeyRangeInfos)
  {
    $this->indexedKeyRangeInfos = $indexedKeyRangeInfos;
  }
  
  public function getIndexedKeyRangeInfos()
  {
    return $this->indexedKeyRangeInfos;
  }
  
  public function setInfo(LocalizedString $info)
  {
    $this->info = $info;
  }
  
  public function getInfo()
  {
    return $this->info;
  }
  
  public function setMatrix(MetricMatrix $matrix)
  {
    $this->matrix = $matrix;
  }
  
  public function getMatrix()
  {
    return $this->matrix;
  }
  
  public function setUnit(LocalizedString $unit)
  {
    $this->unit = $unit;
  }
  
  public function getUnit()
  {
    return $this->unit;
  }
  
  public function setVisible($visible)
  {
    $this->visible = $visible;
  }
  
  public function getVisible()
  {
    return $this->visible;
  }
}


class_alias(Metric::class, 'Google_Service_Spanner_Metric');
