<?php


namespace Google\Service\SemanticTile;

class Row extends \Google\Collection
{
  protected $collection_key = 'altitudeDiffs';
  public $altitudeDiffs;

  public function setAltitudeDiffs($altitudeDiffs)
  {
    $this->altitudeDiffs = $altitudeDiffs;
  }
  public function getAltitudeDiffs()
  {
    return $this->altitudeDiffs;
  }
}


class_alias(Row::class, 'Google_Service_SemanticTile_Row');
