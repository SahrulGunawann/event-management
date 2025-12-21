<?php


namespace Google\Service\Sheets;

class CutPasteRequest extends \Google\Model
{
  
  public const PASTE_TYPE_PASTE_NORMAL = 'PASTE_NORMAL';
  
  public const PASTE_TYPE_PASTE_VALUES = 'PASTE_VALUES';
  
  public const PASTE_TYPE_PASTE_FORMAT = 'PASTE_FORMAT';
  
  public const PASTE_TYPE_PASTE_NO_BORDERS = 'PASTE_NO_BORDERS';
  
  public const PASTE_TYPE_PASTE_FORMULA = 'PASTE_FORMULA';
  
  public const PASTE_TYPE_PASTE_DATA_VALIDATION = 'PASTE_DATA_VALIDATION';
  
  public const PASTE_TYPE_PASTE_CONDITIONAL_FORMATTING = 'PASTE_CONDITIONAL_FORMATTING';
  protected $destinationType = GridCoordinate::class;
  protected $destinationDataType = '';
  
  public $pasteType;
  protected $sourceType = GridRange::class;
  protected $sourceDataType = '';

  
  public function setDestination(GridCoordinate $destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setPasteType($pasteType)
  {
    $this->pasteType = $pasteType;
  }
  
  public function getPasteType()
  {
    return $this->pasteType;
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


class_alias(CutPasteRequest::class, 'Google_Service_Sheets_CutPasteRequest');
