<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1HistogramQueryPropertyNameFilter extends \Google\Collection
{
  
  public const YA_XIS_HISTOGRAM_YAXIS_DOCUMENT = 'HISTOGRAM_YAXIS_DOCUMENT';
  
  public const YA_XIS_HISTOGRAM_YAXIS_PROPERTY = 'HISTOGRAM_YAXIS_PROPERTY';
  protected $collection_key = 'propertyNames';
  
  public $documentSchemas;
  
  public $propertyNames;
  
  public $yAxis;

  
  public function setDocumentSchemas($documentSchemas)
  {
    $this->documentSchemas = $documentSchemas;
  }
  
  public function getDocumentSchemas()
  {
    return $this->documentSchemas;
  }
  
  public function setPropertyNames($propertyNames)
  {
    $this->propertyNames = $propertyNames;
  }
  
  public function getPropertyNames()
  {
    return $this->propertyNames;
  }
  
  public function setYAxis($yAxis)
  {
    $this->yAxis = $yAxis;
  }
  
  public function getYAxis()
  {
    return $this->yAxis;
  }
}


class_alias(GoogleCloudContentwarehouseV1HistogramQueryPropertyNameFilter::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1HistogramQueryPropertyNameFilter');
