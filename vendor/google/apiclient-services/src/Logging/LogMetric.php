<?php


namespace Google\Service\Logging;

class LogMetric extends \Google\Model
{
  
  public const VERSION_V2 = 'V2';
  
  public const VERSION_V1 = 'V1';
  
  public $bucketName;
  protected $bucketOptionsType = BucketOptions::class;
  protected $bucketOptionsDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $disabled;
  
  public $filter;
  
  public $labelExtractors;
  protected $metricDescriptorType = MetricDescriptor::class;
  protected $metricDescriptorDataType = '';
  
  public $name;
  
  public $resourceName;
  
  public $updateTime;
  
  public $valueExtractor;
  
  public $version;

  
  public function setBucketName($bucketName)
  {
    $this->bucketName = $bucketName;
  }
  
  public function getBucketName()
  {
    return $this->bucketName;
  }
  
  public function setBucketOptions(BucketOptions $bucketOptions)
  {
    $this->bucketOptions = $bucketOptions;
  }
  
  public function getBucketOptions()
  {
    return $this->bucketOptions;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setLabelExtractors($labelExtractors)
  {
    $this->labelExtractors = $labelExtractors;
  }
  
  public function getLabelExtractors()
  {
    return $this->labelExtractors;
  }
  
  public function setMetricDescriptor(MetricDescriptor $metricDescriptor)
  {
    $this->metricDescriptor = $metricDescriptor;
  }
  
  public function getMetricDescriptor()
  {
    return $this->metricDescriptor;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setValueExtractor($valueExtractor)
  {
    $this->valueExtractor = $valueExtractor;
  }
  
  public function getValueExtractor()
  {
    return $this->valueExtractor;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(LogMetric::class, 'Google_Service_Logging_LogMetric');
