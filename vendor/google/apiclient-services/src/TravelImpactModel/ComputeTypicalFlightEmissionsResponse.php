<?php


namespace Google\Service\TravelImpactModel;

class ComputeTypicalFlightEmissionsResponse extends \Google\Collection
{
  protected $collection_key = 'typicalFlightEmissions';
  protected $modelVersionType = ModelVersion::class;
  protected $modelVersionDataType = '';
  protected $typicalFlightEmissionsType = TypicalFlightEmissions::class;
  protected $typicalFlightEmissionsDataType = 'array';

  
  public function setModelVersion(ModelVersion $modelVersion)
  {
    $this->modelVersion = $modelVersion;
  }
  
  public function getModelVersion()
  {
    return $this->modelVersion;
  }
  
  public function setTypicalFlightEmissions($typicalFlightEmissions)
  {
    $this->typicalFlightEmissions = $typicalFlightEmissions;
  }
  
  public function getTypicalFlightEmissions()
  {
    return $this->typicalFlightEmissions;
  }
}


class_alias(ComputeTypicalFlightEmissionsResponse::class, 'Google_Service_TravelImpactModel_ComputeTypicalFlightEmissionsResponse');
