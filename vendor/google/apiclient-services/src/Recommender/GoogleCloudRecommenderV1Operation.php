<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1Operation extends \Google\Model
{
  
  public $action;
  
  public $path;
  
  public $pathFilters;
  protected $pathValueMatchersType = GoogleCloudRecommenderV1ValueMatcher::class;
  protected $pathValueMatchersDataType = 'map';
  
  public $resource;
  
  public $resourceType;
  
  public $sourcePath;
  
  public $sourceResource;
  
  public $value;
  protected $valueMatcherType = GoogleCloudRecommenderV1ValueMatcher::class;
  protected $valueMatcherDataType = '';

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setPathFilters($pathFilters)
  {
    $this->pathFilters = $pathFilters;
  }
  
  public function getPathFilters()
  {
    return $this->pathFilters;
  }
  
  public function setPathValueMatchers($pathValueMatchers)
  {
    $this->pathValueMatchers = $pathValueMatchers;
  }
  
  public function getPathValueMatchers()
  {
    return $this->pathValueMatchers;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setSourcePath($sourcePath)
  {
    $this->sourcePath = $sourcePath;
  }
  
  public function getSourcePath()
  {
    return $this->sourcePath;
  }
  
  public function setSourceResource($sourceResource)
  {
    $this->sourceResource = $sourceResource;
  }
  
  public function getSourceResource()
  {
    return $this->sourceResource;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
  
  public function setValueMatcher(GoogleCloudRecommenderV1ValueMatcher $valueMatcher)
  {
    $this->valueMatcher = $valueMatcher;
  }
  
  public function getValueMatcher()
  {
    return $this->valueMatcher;
  }
}


class_alias(GoogleCloudRecommenderV1Operation::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1Operation');
