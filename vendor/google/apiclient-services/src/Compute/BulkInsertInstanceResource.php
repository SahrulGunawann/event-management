<?php


namespace Google\Service\Compute;

class BulkInsertInstanceResource extends \Google\Model
{
  
  public $count;
  protected $instancePropertiesType = InstanceProperties::class;
  protected $instancePropertiesDataType = '';
  protected $locationPolicyType = LocationPolicy::class;
  protected $locationPolicyDataType = '';
  
  public $minCount;
  
  public $namePattern;
  protected $perInstancePropertiesType = BulkInsertInstanceResourcePerInstanceProperties::class;
  protected $perInstancePropertiesDataType = 'map';
  
  public $sourceInstanceTemplate;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setInstanceProperties(InstanceProperties $instanceProperties)
  {
    $this->instanceProperties = $instanceProperties;
  }
  
  public function getInstanceProperties()
  {
    return $this->instanceProperties;
  }
  
  public function setLocationPolicy(LocationPolicy $locationPolicy)
  {
    $this->locationPolicy = $locationPolicy;
  }
  
  public function getLocationPolicy()
  {
    return $this->locationPolicy;
  }
  
  public function setMinCount($minCount)
  {
    $this->minCount = $minCount;
  }
  
  public function getMinCount()
  {
    return $this->minCount;
  }
  
  public function setNamePattern($namePattern)
  {
    $this->namePattern = $namePattern;
  }
  
  public function getNamePattern()
  {
    return $this->namePattern;
  }
  
  public function setPerInstanceProperties($perInstanceProperties)
  {
    $this->perInstanceProperties = $perInstanceProperties;
  }
  
  public function getPerInstanceProperties()
  {
    return $this->perInstanceProperties;
  }
  
  public function setSourceInstanceTemplate($sourceInstanceTemplate)
  {
    $this->sourceInstanceTemplate = $sourceInstanceTemplate;
  }
  
  public function getSourceInstanceTemplate()
  {
    return $this->sourceInstanceTemplate;
  }
}


class_alias(BulkInsertInstanceResource::class, 'Google_Service_Compute_BulkInsertInstanceResource');
