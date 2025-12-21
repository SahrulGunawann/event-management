<?php


namespace Google\Service\Slides;

class Recolor extends \Google\Collection
{
  
  public const NAME_NONE = 'NONE';
  
  public const NAME_LIGHT1 = 'LIGHT1';
  
  public const NAME_LIGHT2 = 'LIGHT2';
  
  public const NAME_LIGHT3 = 'LIGHT3';
  
  public const NAME_LIGHT4 = 'LIGHT4';
  
  public const NAME_LIGHT5 = 'LIGHT5';
  
  public const NAME_LIGHT6 = 'LIGHT6';
  
  public const NAME_LIGHT7 = 'LIGHT7';
  
  public const NAME_LIGHT8 = 'LIGHT8';
  
  public const NAME_LIGHT9 = 'LIGHT9';
  
  public const NAME_LIGHT10 = 'LIGHT10';
  
  public const NAME_DARK1 = 'DARK1';
  
  public const NAME_DARK2 = 'DARK2';
  
  public const NAME_DARK3 = 'DARK3';
  
  public const NAME_DARK4 = 'DARK4';
  
  public const NAME_DARK5 = 'DARK5';
  
  public const NAME_DARK6 = 'DARK6';
  
  public const NAME_DARK7 = 'DARK7';
  
  public const NAME_DARK8 = 'DARK8';
  
  public const NAME_DARK9 = 'DARK9';
  
  public const NAME_DARK10 = 'DARK10';
  
  public const NAME_GRAYSCALE = 'GRAYSCALE';
  
  public const NAME_NEGATIVE = 'NEGATIVE';
  
  public const NAME_SEPIA = 'SEPIA';
  
  public const NAME_CUSTOM = 'CUSTOM';
  protected $collection_key = 'recolorStops';
  
  public $name;
  protected $recolorStopsType = ColorStop::class;
  protected $recolorStopsDataType = 'array';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRecolorStops($recolorStops)
  {
    $this->recolorStops = $recolorStops;
  }
  
  public function getRecolorStops()
  {
    return $this->recolorStops;
  }
}


class_alias(Recolor::class, 'Google_Service_Slides_Recolor');
