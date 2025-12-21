<?php


namespace Google\Service\Sheets;

class SourceAndDestination extends \Google\Model
{
  
  public const DIMENSION_DIMENSION_UNSPECIFIED = 'DIMENSION_UNSPECIFIED';
  
  public const DIMENSION_ROWS = 'ROWS';
  
  public const DIMENSION_COLUMNS = 'COLUMNS';
  
  public $dimension;
  
  public $fillLength;
  protected $sourceType = GridRange::class;
  protected $sourceDataType = '';

  
  public function setDimension($dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setFillLength($fillLength)
  {
    $this->fillLength = $fillLength;
  }
  
  public function getFillLength()
  {
    return $this->fillLength;
  }
  
  public function setSource(GridRange $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(SourceAndDestination::class, 'Google_Service_Sheets_SourceAndDestination');
