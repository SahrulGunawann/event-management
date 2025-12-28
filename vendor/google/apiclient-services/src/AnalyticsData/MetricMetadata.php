<?php


namespace Google\Service\AnalyticsData;

class MetricMetadata extends \Google\Collection
{
  
  public const TYPE_METRIC_TYPE_UNSPECIFIED = 'METRIC_TYPE_UNSPECIFIED';
  
  public const TYPE_TYPE_INTEGER = 'TYPE_INTEGER';
  
  public const TYPE_TYPE_FLOAT = 'TYPE_FLOAT';
  
  public const TYPE_TYPE_SECONDS = 'TYPE_SECONDS';
  
  public const TYPE_TYPE_MILLISECONDS = 'TYPE_MILLISECONDS';
  
  public const TYPE_TYPE_MINUTES = 'TYPE_MINUTES';
  
  public const TYPE_TYPE_HOURS = 'TYPE_HOURS';
  
  public const TYPE_TYPE_STANDARD = 'TYPE_STANDARD';
  
  public const TYPE_TYPE_CURRENCY = 'TYPE_CURRENCY';
  
  public const TYPE_TYPE_FEET = 'TYPE_FEET';
  
  public const TYPE_TYPE_MILES = 'TYPE_MILES';
  
  public const TYPE_TYPE_METERS = 'TYPE_METERS';
  
  public const TYPE_TYPE_KILOMETERS = 'TYPE_KILOMETERS';
  protected $collection_key = 'deprecatedApiNames';
  
  public $apiName;
  
  public $blockedReasons;
  
  public $category;
  
  public $customDefinition;
  
  public $deprecatedApiNames;
  
  public $description;
  
  public $expression;
  
  public $type;
  
  public $uiName;

  
  public function setApiName($apiName)
  {
    $this->apiName = $apiName;
  }
  
  public function getApiName()
  {
    return $this->apiName;
  }
  
  public function setBlockedReasons($blockedReasons)
  {
    $this->blockedReasons = $blockedReasons;
  }
  
  public function getBlockedReasons()
  {
    return $this->blockedReasons;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setCustomDefinition($customDefinition)
  {
    $this->customDefinition = $customDefinition;
  }
  
  public function getCustomDefinition()
  {
    return $this->customDefinition;
  }
  
  public function setDeprecatedApiNames($deprecatedApiNames)
  {
    $this->deprecatedApiNames = $deprecatedApiNames;
  }
  
  public function getDeprecatedApiNames()
  {
    return $this->deprecatedApiNames;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExpression($expression)
  {
    $this->expression = $expression;
  }
  
  public function getExpression()
  {
    return $this->expression;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUiName($uiName)
  {
    $this->uiName = $uiName;
  }
  
  public function getUiName()
  {
    return $this->uiName;
  }
}


class_alias(MetricMetadata::class, 'Google_Service_AnalyticsData_MetricMetadata');
