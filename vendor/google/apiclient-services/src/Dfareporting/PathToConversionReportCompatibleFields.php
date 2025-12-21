<?php


namespace Google\Service\Dfareporting;

class PathToConversionReportCompatibleFields extends \Google\Collection
{
  protected $collection_key = 'perInteractionDimensions';
  protected $conversionDimensionsType = Dimension::class;
  protected $conversionDimensionsDataType = 'array';
  protected $customFloodlightVariablesType = Dimension::class;
  protected $customFloodlightVariablesDataType = 'array';
  
  public $kind;
  protected $metricsType = Metric::class;
  protected $metricsDataType = 'array';
  protected $perInteractionDimensionsType = Dimension::class;
  protected $perInteractionDimensionsDataType = 'array';

  
  public function setConversionDimensions($conversionDimensions)
  {
    $this->conversionDimensions = $conversionDimensions;
  }
  
  public function getConversionDimensions()
  {
    return $this->conversionDimensions;
  }
  
  public function setCustomFloodlightVariables($customFloodlightVariables)
  {
    $this->customFloodlightVariables = $customFloodlightVariables;
  }
  
  public function getCustomFloodlightVariables()
  {
    return $this->customFloodlightVariables;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setPerInteractionDimensions($perInteractionDimensions)
  {
    $this->perInteractionDimensions = $perInteractionDimensions;
  }
  
  public function getPerInteractionDimensions()
  {
    return $this->perInteractionDimensions;
  }
}


class_alias(PathToConversionReportCompatibleFields::class, 'Google_Service_Dfareporting_PathToConversionReportCompatibleFields');
