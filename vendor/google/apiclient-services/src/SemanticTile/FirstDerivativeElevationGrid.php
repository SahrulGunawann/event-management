<?php


namespace Google\Service\SemanticTile;

class FirstDerivativeElevationGrid extends \Google\Collection
{
  protected $collection_key = 'rows';
  public $altitudeMultiplier;
  protected $rowsType = Row::class;
  protected $rowsDataType = 'array';

  public function setAltitudeMultiplier($altitudeMultiplier)
  {
    $this->altitudeMultiplier = $altitudeMultiplier;
  }
  public function getAltitudeMultiplier()
  {
    return $this->altitudeMultiplier;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
}


class_alias(FirstDerivativeElevationGrid::class, 'Google_Service_SemanticTile_FirstDerivativeElevationGrid');
