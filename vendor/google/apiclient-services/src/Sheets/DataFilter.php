<?php


namespace Google\Service\Sheets;

class DataFilter extends \Google\Model
{
  
  public $a1Range;
  protected $developerMetadataLookupType = DeveloperMetadataLookup::class;
  protected $developerMetadataLookupDataType = '';
  protected $gridRangeType = GridRange::class;
  protected $gridRangeDataType = '';

  
  public function setA1Range($a1Range)
  {
    $this->a1Range = $a1Range;
  }
  
  public function getA1Range()
  {
    return $this->a1Range;
  }
  
  public function setDeveloperMetadataLookup(DeveloperMetadataLookup $developerMetadataLookup)
  {
    $this->developerMetadataLookup = $developerMetadataLookup;
  }
  
  public function getDeveloperMetadataLookup()
  {
    return $this->developerMetadataLookup;
  }
  
  public function setGridRange(GridRange $gridRange)
  {
    $this->gridRange = $gridRange;
  }
  
  public function getGridRange()
  {
    return $this->gridRange;
  }
}


class_alias(DataFilter::class, 'Google_Service_Sheets_DataFilter');
