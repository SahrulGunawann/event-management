<?php


namespace Google\Service\Slides;

class LineProperties extends \Google\Model
{
  
  public const DASH_STYLE_DASH_STYLE_UNSPECIFIED = 'DASH_STYLE_UNSPECIFIED';
  
  public const DASH_STYLE_SOLID = 'SOLID';
  
  public const DASH_STYLE_DOT = 'DOT';
  
  public const DASH_STYLE_DASH = 'DASH';
  
  public const DASH_STYLE_DASH_DOT = 'DASH_DOT';
  
  public const DASH_STYLE_LONG_DASH = 'LONG_DASH';
  
  public const DASH_STYLE_LONG_DASH_DOT = 'LONG_DASH_DOT';
  
  public const END_ARROW_ARROW_STYLE_UNSPECIFIED = 'ARROW_STYLE_UNSPECIFIED';
  
  public const END_ARROW_NONE = 'NONE';
  
  public const END_ARROW_STEALTH_ARROW = 'STEALTH_ARROW';
  
  public const END_ARROW_FILL_ARROW = 'FILL_ARROW';
  
  public const END_ARROW_FILL_CIRCLE = 'FILL_CIRCLE';
  
  public const END_ARROW_FILL_SQUARE = 'FILL_SQUARE';
  
  public const END_ARROW_FILL_DIAMOND = 'FILL_DIAMOND';
  
  public const END_ARROW_OPEN_ARROW = 'OPEN_ARROW';
  
  public const END_ARROW_OPEN_CIRCLE = 'OPEN_CIRCLE';
  
  public const END_ARROW_OPEN_SQUARE = 'OPEN_SQUARE';
  
  public const END_ARROW_OPEN_DIAMOND = 'OPEN_DIAMOND';
  
  public const START_ARROW_ARROW_STYLE_UNSPECIFIED = 'ARROW_STYLE_UNSPECIFIED';
  
  public const START_ARROW_NONE = 'NONE';
  
  public const START_ARROW_STEALTH_ARROW = 'STEALTH_ARROW';
  
  public const START_ARROW_FILL_ARROW = 'FILL_ARROW';
  
  public const START_ARROW_FILL_CIRCLE = 'FILL_CIRCLE';
  
  public const START_ARROW_FILL_SQUARE = 'FILL_SQUARE';
  
  public const START_ARROW_FILL_DIAMOND = 'FILL_DIAMOND';
  
  public const START_ARROW_OPEN_ARROW = 'OPEN_ARROW';
  
  public const START_ARROW_OPEN_CIRCLE = 'OPEN_CIRCLE';
  
  public const START_ARROW_OPEN_SQUARE = 'OPEN_SQUARE';
  
  public const START_ARROW_OPEN_DIAMOND = 'OPEN_DIAMOND';
  
  public $dashStyle;
  
  public $endArrow;
  protected $endConnectionType = LineConnection::class;
  protected $endConnectionDataType = '';
  protected $lineFillType = LineFill::class;
  protected $lineFillDataType = '';
  protected $linkType = Link::class;
  protected $linkDataType = '';
  
  public $startArrow;
  protected $startConnectionType = LineConnection::class;
  protected $startConnectionDataType = '';
  protected $weightType = Dimension::class;
  protected $weightDataType = '';

  
  public function setDashStyle($dashStyle)
  {
    $this->dashStyle = $dashStyle;
  }
  
  public function getDashStyle()
  {
    return $this->dashStyle;
  }
  
  public function setEndArrow($endArrow)
  {
    $this->endArrow = $endArrow;
  }
  
  public function getEndArrow()
  {
    return $this->endArrow;
  }
  
  public function setEndConnection(LineConnection $endConnection)
  {
    $this->endConnection = $endConnection;
  }
  
  public function getEndConnection()
  {
    return $this->endConnection;
  }
  
  public function setLineFill(LineFill $lineFill)
  {
    $this->lineFill = $lineFill;
  }
  
  public function getLineFill()
  {
    return $this->lineFill;
  }
  
  public function setLink(Link $link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
  
  public function setStartArrow($startArrow)
  {
    $this->startArrow = $startArrow;
  }
  
  public function getStartArrow()
  {
    return $this->startArrow;
  }
  
  public function setStartConnection(LineConnection $startConnection)
  {
    $this->startConnection = $startConnection;
  }
  
  public function getStartConnection()
  {
    return $this->startConnection;
  }
  
  public function setWeight(Dimension $weight)
  {
    $this->weight = $weight;
  }
  
  public function getWeight()
  {
    return $this->weight;
  }
}


class_alias(LineProperties::class, 'Google_Service_Slides_LineProperties');
