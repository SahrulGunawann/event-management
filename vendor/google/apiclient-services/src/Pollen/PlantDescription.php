<?php


namespace Google\Service\Pollen;

class PlantDescription extends \Google\Model
{
  
  public const TYPE_POLLEN_TYPE_UNSPECIFIED = 'POLLEN_TYPE_UNSPECIFIED';
  
  public const TYPE_GRASS = 'GRASS';
  
  public const TYPE_TREE = 'TREE';
  
  public const TYPE_WEED = 'WEED';
  
  public $crossReaction;
  
  public $family;
  
  public $picture;
  
  public $pictureCloseup;
  
  public $season;
  
  public $specialColors;
  
  public $specialShapes;
  
  public $type;

  
  public function setCrossReaction($crossReaction)
  {
    $this->crossReaction = $crossReaction;
  }
  
  public function getCrossReaction()
  {
    return $this->crossReaction;
  }
  
  public function setFamily($family)
  {
    $this->family = $family;
  }
  
  public function getFamily()
  {
    return $this->family;
  }
  
  public function setPicture($picture)
  {
    $this->picture = $picture;
  }
  
  public function getPicture()
  {
    return $this->picture;
  }
  
  public function setPictureCloseup($pictureCloseup)
  {
    $this->pictureCloseup = $pictureCloseup;
  }
  
  public function getPictureCloseup()
  {
    return $this->pictureCloseup;
  }
  
  public function setSeason($season)
  {
    $this->season = $season;
  }
  
  public function getSeason()
  {
    return $this->season;
  }
  
  public function setSpecialColors($specialColors)
  {
    $this->specialColors = $specialColors;
  }
  
  public function getSpecialColors()
  {
    return $this->specialColors;
  }
  
  public function setSpecialShapes($specialShapes)
  {
    $this->specialShapes = $specialShapes;
  }
  
  public function getSpecialShapes()
  {
    return $this->specialShapes;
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


class_alias(PlantDescription::class, 'Google_Service_Pollen_PlantDescription');
