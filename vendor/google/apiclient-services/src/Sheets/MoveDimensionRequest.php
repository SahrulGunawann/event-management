<?php


namespace Google\Service\Sheets;

class MoveDimensionRequest extends \Google\Model
{
  
  public $destinationIndex;
  protected $sourceType = DimensionRange::class;
  protected $sourceDataType = '';

  
  public function setDestinationIndex($destinationIndex)
  {
    $this->destinationIndex = $destinationIndex;
  }
  
  public function getDestinationIndex()
  {
    return $this->destinationIndex;
  }
  
  public function setSource(DimensionRange $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(MoveDimensionRequest::class, 'Google_Service_Sheets_MoveDimensionRequest');
