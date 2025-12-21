<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StudySpec extends \Google\Collection
{
  
  public const ALGORITHM_ALGORITHM_UNSPECIFIED = 'ALGORITHM_UNSPECIFIED';
  
  public const ALGORITHM_GRID_SEARCH = 'GRID_SEARCH';
  
  public const ALGORITHM_RANDOM_SEARCH = 'RANDOM_SEARCH';
  
  public const MEASUREMENT_SELECTION_TYPE_MEASUREMENT_SELECTION_TYPE_UNSPECIFIED = 'MEASUREMENT_SELECTION_TYPE_UNSPECIFIED';
  
  public const MEASUREMENT_SELECTION_TYPE_LAST_MEASUREMENT = 'LAST_MEASUREMENT';
  
  public const MEASUREMENT_SELECTION_TYPE_BEST_MEASUREMENT = 'BEST_MEASUREMENT';
  
  public const OBSERVATION_NOISE_OBSERVATION_NOISE_UNSPECIFIED = 'OBSERVATION_NOISE_UNSPECIFIED';
  
  public const OBSERVATION_NOISE_LOW = 'LOW';
  
  public const OBSERVATION_NOISE_HIGH = 'HIGH';
  protected $collection_key = 'parameters';
  
  public $algorithm;
  protected $convexAutomatedStoppingSpecType = GoogleCloudAiplatformV1StudySpecConvexAutomatedStoppingSpec::class;
  protected $convexAutomatedStoppingSpecDataType = '';
  protected $decayCurveStoppingSpecType = GoogleCloudAiplatformV1StudySpecDecayCurveAutomatedStoppingSpec::class;
  protected $decayCurveStoppingSpecDataType = '';
  
  public $measurementSelectionType;
  protected $medianAutomatedStoppingSpecType = GoogleCloudAiplatformV1StudySpecMedianAutomatedStoppingSpec::class;
  protected $medianAutomatedStoppingSpecDataType = '';
  protected $metricsType = GoogleCloudAiplatformV1StudySpecMetricSpec::class;
  protected $metricsDataType = 'array';
  
  public $observationNoise;
  protected $parametersType = GoogleCloudAiplatformV1StudySpecParameterSpec::class;
  protected $parametersDataType = 'array';
  protected $studyStoppingConfigType = GoogleCloudAiplatformV1StudySpecStudyStoppingConfig::class;
  protected $studyStoppingConfigDataType = '';

  
  public function setAlgorithm($algorithm)
  {
    $this->algorithm = $algorithm;
  }
  
  public function getAlgorithm()
  {
    return $this->algorithm;
  }
  
  public function setConvexAutomatedStoppingSpec(GoogleCloudAiplatformV1StudySpecConvexAutomatedStoppingSpec $convexAutomatedStoppingSpec)
  {
    $this->convexAutomatedStoppingSpec = $convexAutomatedStoppingSpec;
  }
  
  public function getConvexAutomatedStoppingSpec()
  {
    return $this->convexAutomatedStoppingSpec;
  }
  
  public function setDecayCurveStoppingSpec(GoogleCloudAiplatformV1StudySpecDecayCurveAutomatedStoppingSpec $decayCurveStoppingSpec)
  {
    $this->decayCurveStoppingSpec = $decayCurveStoppingSpec;
  }
  
  public function getDecayCurveStoppingSpec()
  {
    return $this->decayCurveStoppingSpec;
  }
  
  public function setMeasurementSelectionType($measurementSelectionType)
  {
    $this->measurementSelectionType = $measurementSelectionType;
  }
  
  public function getMeasurementSelectionType()
  {
    return $this->measurementSelectionType;
  }
  
  public function setMedianAutomatedStoppingSpec(GoogleCloudAiplatformV1StudySpecMedianAutomatedStoppingSpec $medianAutomatedStoppingSpec)
  {
    $this->medianAutomatedStoppingSpec = $medianAutomatedStoppingSpec;
  }
  
  public function getMedianAutomatedStoppingSpec()
  {
    return $this->medianAutomatedStoppingSpec;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setObservationNoise($observationNoise)
  {
    $this->observationNoise = $observationNoise;
  }
  
  public function getObservationNoise()
  {
    return $this->observationNoise;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setStudyStoppingConfig(GoogleCloudAiplatformV1StudySpecStudyStoppingConfig $studyStoppingConfig)
  {
    $this->studyStoppingConfig = $studyStoppingConfig;
  }
  
  public function getStudyStoppingConfig()
  {
    return $this->studyStoppingConfig;
  }
}


class_alias(GoogleCloudAiplatformV1StudySpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StudySpec');
