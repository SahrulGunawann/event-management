<?php


namespace Google\Service\Sheets;

class PivotGroupSortValueBucket extends \Google\Collection
{
  protected $collection_key = 'buckets';
  protected $bucketsType = ExtendedValue::class;
  protected $bucketsDataType = 'array';
  
  public $valuesIndex;

  
  public function setBuckets($buckets)
  {
    $this->buckets = $buckets;
  }
  
  public function getBuckets()
  {
    return $this->buckets;
  }
  
  public function setValuesIndex($valuesIndex)
  {
    $this->valuesIndex = $valuesIndex;
  }
  
  public function getValuesIndex()
  {
    return $this->valuesIndex;
  }
}


class_alias(PivotGroupSortValueBucket::class, 'Google_Service_Sheets_PivotGroupSortValueBucket');
