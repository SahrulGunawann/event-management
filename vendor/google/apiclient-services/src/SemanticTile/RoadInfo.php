<?php


namespace Google\Service\SemanticTile;

class RoadInfo extends \Google\Model
{
  public $isPrivate;

  public function setIsPrivate($isPrivate)
  {
    $this->isPrivate = $isPrivate;
  }
  public function getIsPrivate()
  {
    return $this->isPrivate;
  }
}


class_alias(RoadInfo::class, 'Google_Service_SemanticTile_RoadInfo');
