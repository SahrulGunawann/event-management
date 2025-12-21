<?php


namespace Google\Service\TravelImpactModel;

class FlightWithEmissions extends \Google\Model
{
  
  public const CONTRAILS_IMPACT_BUCKET_CONTRAILS_IMPACT_UNSPECIFIED = 'CONTRAILS_IMPACT_UNSPECIFIED';
  
  public const CONTRAILS_IMPACT_BUCKET_CONTRAILS_IMPACT_NEGLIGIBLE = 'CONTRAILS_IMPACT_NEGLIGIBLE';
  
  public const CONTRAILS_IMPACT_BUCKET_CONTRAILS_IMPACT_MODERATE = 'CONTRAILS_IMPACT_MODERATE';
  
  public const CONTRAILS_IMPACT_BUCKET_CONTRAILS_IMPACT_SEVERE = 'CONTRAILS_IMPACT_SEVERE';
  
  public const SOURCE_SOURCE_UNSPECIFIED = 'SOURCE_UNSPECIFIED';
  
  public const SOURCE_TIM = 'TIM';
  
  public const SOURCE_EASA = 'EASA';
  
  public $contrailsImpactBucket;
  protected $easaLabelMetadataType = EasaLabelMetadata::class;
  protected $easaLabelMetadataDataType = '';
  protected $emissionsGramsPerPaxType = EmissionsGramsPerPax::class;
  protected $emissionsGramsPerPaxDataType = '';
  protected $flightType = Flight::class;
  protected $flightDataType = '';
  
  public $source;

  
  public function setContrailsImpactBucket($contrailsImpactBucket)
  {
    $this->contrailsImpactBucket = $contrailsImpactBucket;
  }
  
  public function getContrailsImpactBucket()
  {
    return $this->contrailsImpactBucket;
  }
  
  public function setEasaLabelMetadata(EasaLabelMetadata $easaLabelMetadata)
  {
    $this->easaLabelMetadata = $easaLabelMetadata;
  }
  
  public function getEasaLabelMetadata()
  {
    return $this->easaLabelMetadata;
  }
  
  public function setEmissionsGramsPerPax(EmissionsGramsPerPax $emissionsGramsPerPax)
  {
    $this->emissionsGramsPerPax = $emissionsGramsPerPax;
  }
  
  public function getEmissionsGramsPerPax()
  {
    return $this->emissionsGramsPerPax;
  }
  
  public function setFlight(Flight $flight)
  {
    $this->flight = $flight;
  }
  
  public function getFlight()
  {
    return $this->flight;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(FlightWithEmissions::class, 'Google_Service_TravelImpactModel_FlightWithEmissions');
