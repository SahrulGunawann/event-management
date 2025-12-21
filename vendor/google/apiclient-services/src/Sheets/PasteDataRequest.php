<?php


namespace Google\Service\Sheets;

class PasteDataRequest extends \Google\Model
{
  
  public const TYPE_PASTE_NORMAL = 'PASTE_NORMAL';
  
  public const TYPE_PASTE_VALUES = 'PASTE_VALUES';
  
  public const TYPE_PASTE_FORMAT = 'PASTE_FORMAT';
  
  public const TYPE_PASTE_NO_BORDERS = 'PASTE_NO_BORDERS';
  
  public const TYPE_PASTE_FORMULA = 'PASTE_FORMULA';
  
  public const TYPE_PASTE_DATA_VALIDATION = 'PASTE_DATA_VALIDATION';
  
  public const TYPE_PASTE_CONDITIONAL_FORMATTING = 'PASTE_CONDITIONAL_FORMATTING';
  protected $coordinateType = GridCoordinate::class;
  protected $coordinateDataType = '';
  
  public $data;
  
  public $delimiter;
  
  public $html;
  
  public $type;

  
  public function setCoordinate(GridCoordinate $coordinate)
  {
    $this->coordinate = $coordinate;
  }
  
  public function getCoordinate()
  {
    return $this->coordinate;
  }
  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setDelimiter($delimiter)
  {
    $this->delimiter = $delimiter;
  }
  
  public function getDelimiter()
  {
    return $this->delimiter;
  }
  
  public function setHtml($html)
  {
    $this->html = $html;
  }
  
  public function getHtml()
  {
    return $this->html;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(PasteDataRequest::class, 'Google_Service_Sheets_PasteDataRequest');
