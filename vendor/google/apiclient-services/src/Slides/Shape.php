<?php


namespace Google\Service\Slides;

class Shape extends \Google\Model
{
  
  public const SHAPE_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const SHAPE_TYPE_TEXT_BOX = 'TEXT_BOX';
  
  public const SHAPE_TYPE_RECTANGLE = 'RECTANGLE';
  
  public const SHAPE_TYPE_ROUND_RECTANGLE = 'ROUND_RECTANGLE';
  
  public const SHAPE_TYPE_ELLIPSE = 'ELLIPSE';
  
  public const SHAPE_TYPE_ARC = 'ARC';
  
  public const SHAPE_TYPE_BENT_ARROW = 'BENT_ARROW';
  
  public const SHAPE_TYPE_BENT_UP_ARROW = 'BENT_UP_ARROW';
  
  public const SHAPE_TYPE_BEVEL = 'BEVEL';
  
  public const SHAPE_TYPE_BLOCK_ARC = 'BLOCK_ARC';
  
  public const SHAPE_TYPE_BRACE_PAIR = 'BRACE_PAIR';
  
  public const SHAPE_TYPE_BRACKET_PAIR = 'BRACKET_PAIR';
  
  public const SHAPE_TYPE_CAN = 'CAN';
  
  public const SHAPE_TYPE_CHEVRON = 'CHEVRON';
  
  public const SHAPE_TYPE_CHORD = 'CHORD';
  
  public const SHAPE_TYPE_CLOUD = 'CLOUD';
  
  public const SHAPE_TYPE_CORNER = 'CORNER';
  
  public const SHAPE_TYPE_CUBE = 'CUBE';
  
  public const SHAPE_TYPE_CURVED_DOWN_ARROW = 'CURVED_DOWN_ARROW';
  
  public const SHAPE_TYPE_CURVED_LEFT_ARROW = 'CURVED_LEFT_ARROW';
  
  public const SHAPE_TYPE_CURVED_RIGHT_ARROW = 'CURVED_RIGHT_ARROW';
  
  public const SHAPE_TYPE_CURVED_UP_ARROW = 'CURVED_UP_ARROW';
  
  public const SHAPE_TYPE_DECAGON = 'DECAGON';
  
  public const SHAPE_TYPE_DIAGONAL_STRIPE = 'DIAGONAL_STRIPE';
  
  public const SHAPE_TYPE_DIAMOND = 'DIAMOND';
  
  public const SHAPE_TYPE_DODECAGON = 'DODECAGON';
  
  public const SHAPE_TYPE_DONUT = 'DONUT';
  
  public const SHAPE_TYPE_DOUBLE_WAVE = 'DOUBLE_WAVE';
  
  public const SHAPE_TYPE_DOWN_ARROW = 'DOWN_ARROW';
  
  public const SHAPE_TYPE_DOWN_ARROW_CALLOUT = 'DOWN_ARROW_CALLOUT';
  
  public const SHAPE_TYPE_FOLDED_CORNER = 'FOLDED_CORNER';
  
  public const SHAPE_TYPE_FRAME = 'FRAME';
  
  public const SHAPE_TYPE_HALF_FRAME = 'HALF_FRAME';
  
  public const SHAPE_TYPE_HEART = 'HEART';
  
  public const SHAPE_TYPE_HEPTAGON = 'HEPTAGON';
  
  public const SHAPE_TYPE_HEXAGON = 'HEXAGON';
  
  public const SHAPE_TYPE_HOME_PLATE = 'HOME_PLATE';
  
  public const SHAPE_TYPE_HORIZONTAL_SCROLL = 'HORIZONTAL_SCROLL';
  
  public const SHAPE_TYPE_IRREGULAR_SEAL_1 = 'IRREGULAR_SEAL_1';
  
  public const SHAPE_TYPE_IRREGULAR_SEAL_2 = 'IRREGULAR_SEAL_2';
  
  public const SHAPE_TYPE_LEFT_ARROW = 'LEFT_ARROW';
  
  public const SHAPE_TYPE_LEFT_ARROW_CALLOUT = 'LEFT_ARROW_CALLOUT';
  
  public const SHAPE_TYPE_LEFT_BRACE = 'LEFT_BRACE';
  
  public const SHAPE_TYPE_LEFT_BRACKET = 'LEFT_BRACKET';
  
  public const SHAPE_TYPE_LEFT_RIGHT_ARROW = 'LEFT_RIGHT_ARROW';
  
  public const SHAPE_TYPE_LEFT_RIGHT_ARROW_CALLOUT = 'LEFT_RIGHT_ARROW_CALLOUT';
  
  public const SHAPE_TYPE_LEFT_RIGHT_UP_ARROW = 'LEFT_RIGHT_UP_ARROW';
  
  public const SHAPE_TYPE_LEFT_UP_ARROW = 'LEFT_UP_ARROW';
  
  public const SHAPE_TYPE_LIGHTNING_BOLT = 'LIGHTNING_BOLT';
  
  public const SHAPE_TYPE_MATH_DIVIDE = 'MATH_DIVIDE';
  
  public const SHAPE_TYPE_MATH_EQUAL = 'MATH_EQUAL';
  
  public const SHAPE_TYPE_MATH_MINUS = 'MATH_MINUS';
  
  public const SHAPE_TYPE_MATH_MULTIPLY = 'MATH_MULTIPLY';
  
  public const SHAPE_TYPE_MATH_NOT_EQUAL = 'MATH_NOT_EQUAL';
  
  public const SHAPE_TYPE_MATH_PLUS = 'MATH_PLUS';
  
  public const SHAPE_TYPE_MOON = 'MOON';
  
  public const SHAPE_TYPE_NO_SMOKING = 'NO_SMOKING';
  
  public const SHAPE_TYPE_NOTCHED_RIGHT_ARROW = 'NOTCHED_RIGHT_ARROW';
  
  public const SHAPE_TYPE_OCTAGON = 'OCTAGON';
  
  public const SHAPE_TYPE_PARALLELOGRAM = 'PARALLELOGRAM';
  
  public const SHAPE_TYPE_PENTAGON = 'PENTAGON';
  
  public const SHAPE_TYPE_PIE = 'PIE';
  
  public const SHAPE_TYPE_PLAQUE = 'PLAQUE';
  
  public const SHAPE_TYPE_PLUS = 'PLUS';
  
  public const SHAPE_TYPE_QUAD_ARROW = 'QUAD_ARROW';
  
  public const SHAPE_TYPE_QUAD_ARROW_CALLOUT = 'QUAD_ARROW_CALLOUT';
  
  public const SHAPE_TYPE_RIBBON = 'RIBBON';
  
  public const SHAPE_TYPE_RIBBON_2 = 'RIBBON_2';
  
  public const SHAPE_TYPE_RIGHT_ARROW = 'RIGHT_ARROW';
  
  public const SHAPE_TYPE_RIGHT_ARROW_CALLOUT = 'RIGHT_ARROW_CALLOUT';
  
  public const SHAPE_TYPE_RIGHT_BRACE = 'RIGHT_BRACE';
  
  public const SHAPE_TYPE_RIGHT_BRACKET = 'RIGHT_BRACKET';
  
  public const SHAPE_TYPE_ROUND_1_RECTANGLE = 'ROUND_1_RECTANGLE';
  
  public const SHAPE_TYPE_ROUND_2_DIAGONAL_RECTANGLE = 'ROUND_2_DIAGONAL_RECTANGLE';
  
  public const SHAPE_TYPE_ROUND_2_SAME_RECTANGLE = 'ROUND_2_SAME_RECTANGLE';
  
  public const SHAPE_TYPE_RIGHT_TRIANGLE = 'RIGHT_TRIANGLE';
  
  public const SHAPE_TYPE_SMILEY_FACE = 'SMILEY_FACE';
  
  public const SHAPE_TYPE_SNIP_1_RECTANGLE = 'SNIP_1_RECTANGLE';
  
  public const SHAPE_TYPE_SNIP_2_DIAGONAL_RECTANGLE = 'SNIP_2_DIAGONAL_RECTANGLE';
  
  public const SHAPE_TYPE_SNIP_2_SAME_RECTANGLE = 'SNIP_2_SAME_RECTANGLE';
  
  public const SHAPE_TYPE_SNIP_ROUND_RECTANGLE = 'SNIP_ROUND_RECTANGLE';
  
  public const SHAPE_TYPE_STAR_10 = 'STAR_10';
  
  public const SHAPE_TYPE_STAR_12 = 'STAR_12';
  
  public const SHAPE_TYPE_STAR_16 = 'STAR_16';
  
  public const SHAPE_TYPE_STAR_24 = 'STAR_24';
  
  public const SHAPE_TYPE_STAR_32 = 'STAR_32';
  
  public const SHAPE_TYPE_STAR_4 = 'STAR_4';
  
  public const SHAPE_TYPE_STAR_5 = 'STAR_5';
  
  public const SHAPE_TYPE_STAR_6 = 'STAR_6';
  
  public const SHAPE_TYPE_STAR_7 = 'STAR_7';
  
  public const SHAPE_TYPE_STAR_8 = 'STAR_8';
  
  public const SHAPE_TYPE_STRIPED_RIGHT_ARROW = 'STRIPED_RIGHT_ARROW';
  
  public const SHAPE_TYPE_SUN = 'SUN';
  
  public const SHAPE_TYPE_TRAPEZOID = 'TRAPEZOID';
  
  public const SHAPE_TYPE_TRIANGLE = 'TRIANGLE';
  
  public const SHAPE_TYPE_UP_ARROW = 'UP_ARROW';
  
  public const SHAPE_TYPE_UP_ARROW_CALLOUT = 'UP_ARROW_CALLOUT';
  
  public const SHAPE_TYPE_UP_DOWN_ARROW = 'UP_DOWN_ARROW';
  
  public const SHAPE_TYPE_UTURN_ARROW = 'UTURN_ARROW';
  
  public const SHAPE_TYPE_VERTICAL_SCROLL = 'VERTICAL_SCROLL';
  
  public const SHAPE_TYPE_WAVE = 'WAVE';
  
  public const SHAPE_TYPE_WEDGE_ELLIPSE_CALLOUT = 'WEDGE_ELLIPSE_CALLOUT';
  
  public const SHAPE_TYPE_WEDGE_RECTANGLE_CALLOUT = 'WEDGE_RECTANGLE_CALLOUT';
  
  public const SHAPE_TYPE_WEDGE_ROUND_RECTANGLE_CALLOUT = 'WEDGE_ROUND_RECTANGLE_CALLOUT';
  
  public const SHAPE_TYPE_FLOW_CHART_ALTERNATE_PROCESS = 'FLOW_CHART_ALTERNATE_PROCESS';
  
  public const SHAPE_TYPE_FLOW_CHART_COLLATE = 'FLOW_CHART_COLLATE';
  
  public const SHAPE_TYPE_FLOW_CHART_CONNECTOR = 'FLOW_CHART_CONNECTOR';
  
  public const SHAPE_TYPE_FLOW_CHART_DECISION = 'FLOW_CHART_DECISION';
  
  public const SHAPE_TYPE_FLOW_CHART_DELAY = 'FLOW_CHART_DELAY';
  
  public const SHAPE_TYPE_FLOW_CHART_DISPLAY = 'FLOW_CHART_DISPLAY';
  
  public const SHAPE_TYPE_FLOW_CHART_DOCUMENT = 'FLOW_CHART_DOCUMENT';
  
  public const SHAPE_TYPE_FLOW_CHART_EXTRACT = 'FLOW_CHART_EXTRACT';
  
  public const SHAPE_TYPE_FLOW_CHART_INPUT_OUTPUT = 'FLOW_CHART_INPUT_OUTPUT';
  
  public const SHAPE_TYPE_FLOW_CHART_INTERNAL_STORAGE = 'FLOW_CHART_INTERNAL_STORAGE';
  
  public const SHAPE_TYPE_FLOW_CHART_MAGNETIC_DISK = 'FLOW_CHART_MAGNETIC_DISK';
  
  public const SHAPE_TYPE_FLOW_CHART_MAGNETIC_DRUM = 'FLOW_CHART_MAGNETIC_DRUM';
  
  public const SHAPE_TYPE_FLOW_CHART_MAGNETIC_TAPE = 'FLOW_CHART_MAGNETIC_TAPE';
  
  public const SHAPE_TYPE_FLOW_CHART_MANUAL_INPUT = 'FLOW_CHART_MANUAL_INPUT';
  
  public const SHAPE_TYPE_FLOW_CHART_MANUAL_OPERATION = 'FLOW_CHART_MANUAL_OPERATION';
  
  public const SHAPE_TYPE_FLOW_CHART_MERGE = 'FLOW_CHART_MERGE';
  
  public const SHAPE_TYPE_FLOW_CHART_MULTIDOCUMENT = 'FLOW_CHART_MULTIDOCUMENT';
  
  public const SHAPE_TYPE_FLOW_CHART_OFFLINE_STORAGE = 'FLOW_CHART_OFFLINE_STORAGE';
  
  public const SHAPE_TYPE_FLOW_CHART_OFFPAGE_CONNECTOR = 'FLOW_CHART_OFFPAGE_CONNECTOR';
  
  public const SHAPE_TYPE_FLOW_CHART_ONLINE_STORAGE = 'FLOW_CHART_ONLINE_STORAGE';
  
  public const SHAPE_TYPE_FLOW_CHART_OR = 'FLOW_CHART_OR';
  
  public const SHAPE_TYPE_FLOW_CHART_PREDEFINED_PROCESS = 'FLOW_CHART_PREDEFINED_PROCESS';
  
  public const SHAPE_TYPE_FLOW_CHART_PREPARATION = 'FLOW_CHART_PREPARATION';
  
  public const SHAPE_TYPE_FLOW_CHART_PROCESS = 'FLOW_CHART_PROCESS';
  
  public const SHAPE_TYPE_FLOW_CHART_PUNCHED_CARD = 'FLOW_CHART_PUNCHED_CARD';
  
  public const SHAPE_TYPE_FLOW_CHART_PUNCHED_TAPE = 'FLOW_CHART_PUNCHED_TAPE';
  
  public const SHAPE_TYPE_FLOW_CHART_SORT = 'FLOW_CHART_SORT';
  
  public const SHAPE_TYPE_FLOW_CHART_SUMMING_JUNCTION = 'FLOW_CHART_SUMMING_JUNCTION';
  
  public const SHAPE_TYPE_FLOW_CHART_TERMINATOR = 'FLOW_CHART_TERMINATOR';
  
  public const SHAPE_TYPE_ARROW_EAST = 'ARROW_EAST';
  
  public const SHAPE_TYPE_ARROW_NORTH_EAST = 'ARROW_NORTH_EAST';
  
  public const SHAPE_TYPE_ARROW_NORTH = 'ARROW_NORTH';
  
  public const SHAPE_TYPE_SPEECH = 'SPEECH';
  
  public const SHAPE_TYPE_STARBURST = 'STARBURST';
  
  public const SHAPE_TYPE_TEARDROP = 'TEARDROP';
  
  public const SHAPE_TYPE_ELLIPSE_RIBBON = 'ELLIPSE_RIBBON';
  
  public const SHAPE_TYPE_ELLIPSE_RIBBON_2 = 'ELLIPSE_RIBBON_2';
  
  public const SHAPE_TYPE_CLOUD_CALLOUT = 'CLOUD_CALLOUT';
  
  public const SHAPE_TYPE_CUSTOM = 'CUSTOM';
  protected $placeholderType = Placeholder::class;
  protected $placeholderDataType = '';
  protected $shapePropertiesType = ShapeProperties::class;
  protected $shapePropertiesDataType = '';
  
  public $shapeType;
  protected $textType = TextContent::class;
  protected $textDataType = '';

  
  public function setPlaceholder(Placeholder $placeholder)
  {
    $this->placeholder = $placeholder;
  }
  
  public function getPlaceholder()
  {
    return $this->placeholder;
  }
  
  public function setShapeProperties(ShapeProperties $shapeProperties)
  {
    $this->shapeProperties = $shapeProperties;
  }
  
  public function getShapeProperties()
  {
    return $this->shapeProperties;
  }
  
  public function setShapeType($shapeType)
  {
    $this->shapeType = $shapeType;
  }
  
  public function getShapeType()
  {
    return $this->shapeType;
  }
  
  public function setText(TextContent $text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(Shape::class, 'Google_Service_Slides_Shape');
