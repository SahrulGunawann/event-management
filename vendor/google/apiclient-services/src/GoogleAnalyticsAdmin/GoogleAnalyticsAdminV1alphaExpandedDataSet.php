<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaExpandedDataSet extends \Google\Collection
{
  protected $collection_key = 'metricNames';
  
  public $dataCollectionStartTime;
  
  public $description;
  protected $dimensionFilterExpressionType = GoogleAnalyticsAdminV1alphaExpandedDataSetFilterExpression::class;
  protected $dimensionFilterExpressionDataType = '';
  
  public $dimensionNames;
  
  public $displayName;
  
  public $metricNames;
  
  public $name;

  
  public function setDataCollectionStartTime($dataCollectionStartTime)
  {
    $this->dataCollectionStartTime = $dataCollectionStartTime;
  }
  
  public function getDataCollectionStartTime()
  {
    return $this->dataCollectionStartTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDimensionFilterExpression(GoogleAnalyticsAdminV1alphaExpandedDataSetFilterExpression $dimensionFilterExpression)
  {
    $this->dimensionFilterExpression = $dimensionFilterExpression;
  }
  
  public function getDimensionFilterExpression()
  {
    return $this->dimensionFilterExpression;
  }
  
  public function setDimensionNames($dimensionNames)
  {
    $this->dimensionNames = $dimensionNames;
  }
  
  public function getDimensionNames()
  {
    return $this->dimensionNames;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMetricNames($metricNames)
  {
    $this->metricNames = $metricNames;
  }
  
  public function getMetricNames()
  {
    return $this->metricNames;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaExpandedDataSet::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaExpandedDataSet');
