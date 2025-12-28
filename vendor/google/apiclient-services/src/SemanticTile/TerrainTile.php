<?php


namespace Google\Service\SemanticTile;

class TerrainTile extends \Google\Model
{
  protected $coordinatesType = TileCoordinates::class;
  protected $coordinatesDataType = '';
  protected $firstDerivativeType = FirstDerivativeElevationGrid::class;
  protected $firstDerivativeDataType = '';
  public $name;
  protected $secondDerivativeType = SecondDerivativeElevationGrid::class;
  protected $secondDerivativeDataType = '';

  
  public function setCoordinates(TileCoordinates $coordinates)
  {
    $this->coordinates = $coordinates;
  }
  
  public function getCoordinates()
  {
    return $this->coordinates;
  }
  
  public function setFirstDerivative(FirstDerivativeElevationGrid $firstDerivative)
  {
    $this->firstDerivative = $firstDerivative;
  }
  
  public function getFirstDerivative()
  {
    return $this->firstDerivative;
  }
  public function setName($name)
  {
    $this->name = $name;
  }
  public function getName()
  {
    return $this->name;
  }
  
  public function setSecondDerivative(SecondDerivativeElevationGrid $secondDerivative)
  {
    $this->secondDerivative = $secondDerivative;
  }
  
  public function getSecondDerivative()
  {
    return $this->secondDerivative;
  }
}


class_alias(TerrainTile::class, 'Google_Service_SemanticTile_TerrainTile');
