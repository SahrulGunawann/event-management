<?php


namespace Google\Service\Dfareporting;

class EventFilter extends \Google\Model
{
  protected $dimensionFilterType = PathReportDimensionValue::class;
  protected $dimensionFilterDataType = '';
  
  public $kind;
  protected $uvarFilterType = UvarFilter::class;
  protected $uvarFilterDataType = '';

  
  public function setDimensionFilter(PathReportDimensionValue $dimensionFilter)
  {
    $this->dimensionFilter = $dimensionFilter;
  }
  
  public function getDimensionFilter()
  {
    return $this->dimensionFilter;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setUvarFilter(UvarFilter $uvarFilter)
  {
    $this->uvarFilter = $uvarFilter;
  }
  
  public function getUvarFilter()
  {
    return $this->uvarFilter;
  }
}


class_alias(EventFilter::class, 'Google_Service_Dfareporting_EventFilter');
