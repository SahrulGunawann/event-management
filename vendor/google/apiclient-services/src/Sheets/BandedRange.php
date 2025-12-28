<?php


namespace Google\Service\Sheets;

class BandedRange extends \Google\Model
{
  
  public $bandedRangeId;
  
  public $bandedRangeReference;
  protected $columnPropertiesType = BandingProperties::class;
  protected $columnPropertiesDataType = '';
  protected $rangeType = GridRange::class;
  protected $rangeDataType = '';
  protected $rowPropertiesType = BandingProperties::class;
  protected $rowPropertiesDataType = '';

  
  public function setBandedRangeId($bandedRangeId)
  {
    $this->bandedRangeId = $bandedRangeId;
  }
  
  public function getBandedRangeId()
  {
    return $this->bandedRangeId;
  }
  
  public function setBandedRangeReference($bandedRangeReference)
  {
    $this->bandedRangeReference = $bandedRangeReference;
  }
  
  public function getBandedRangeReference()
  {
    return $this->bandedRangeReference;
  }
  
  public function setColumnProperties(BandingProperties $columnProperties)
  {
    $this->columnProperties = $columnProperties;
  }
  
  public function getColumnProperties()
  {
    return $this->columnProperties;
  }
  
  public function setRange(GridRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
  
  public function setRowProperties(BandingProperties $rowProperties)
  {
    $this->rowProperties = $rowProperties;
  }
  
  public function getRowProperties()
  {
    return $this->rowProperties;
  }
}


class_alias(BandedRange::class, 'Google_Service_Sheets_BandedRange');
