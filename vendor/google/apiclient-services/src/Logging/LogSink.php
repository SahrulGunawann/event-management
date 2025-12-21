<?php


namespace Google\Service\Logging;

class LogSink extends \Google\Collection
{
  
  public const OUTPUT_VERSION_FORMAT_VERSION_FORMAT_UNSPECIFIED = 'VERSION_FORMAT_UNSPECIFIED';
  
  public const OUTPUT_VERSION_FORMAT_V2 = 'V2';
  
  public const OUTPUT_VERSION_FORMAT_V1 = 'V1';
  protected $collection_key = 'exclusions';
  protected $bigqueryOptionsType = BigQueryOptions::class;
  protected $bigqueryOptionsDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $destination;
  
  public $disabled;
  protected $exclusionsType = LogExclusion::class;
  protected $exclusionsDataType = 'array';
  
  public $filter;
  
  public $includeChildren;
  
  public $interceptChildren;
  
  public $name;
  
  public $outputVersionFormat;
  
  public $resourceName;
  
  public $updateTime;
  
  public $writerIdentity;

  
  public function setBigqueryOptions(BigQueryOptions $bigqueryOptions)
  {
    $this->bigqueryOptions = $bigqueryOptions;
  }
  
  public function getBigqueryOptions()
  {
    return $this->bigqueryOptions;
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
  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setExclusions($exclusions)
  {
    $this->exclusions = $exclusions;
  }
  
  public function getExclusions()
  {
    return $this->exclusions;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setIncludeChildren($includeChildren)
  {
    $this->includeChildren = $includeChildren;
  }
  
  public function getIncludeChildren()
  {
    return $this->includeChildren;
  }
  
  public function setInterceptChildren($interceptChildren)
  {
    $this->interceptChildren = $interceptChildren;
  }
  
  public function getInterceptChildren()
  {
    return $this->interceptChildren;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOutputVersionFormat($outputVersionFormat)
  {
    $this->outputVersionFormat = $outputVersionFormat;
  }
  
  public function getOutputVersionFormat()
  {
    return $this->outputVersionFormat;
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
  
  public function setWriterIdentity($writerIdentity)
  {
    $this->writerIdentity = $writerIdentity;
  }
  
  public function getWriterIdentity()
  {
    return $this->writerIdentity;
  }
}


class_alias(LogSink::class, 'Google_Service_Logging_LogSink');
