<?php


namespace Google\Service\ContainerAnalysis;

class Metadata extends \Google\Model
{
  
  public $buildFinishedOn;
  
  public $buildInvocationId;
  
  public $buildStartedOn;
  protected $completenessType = Completeness::class;
  protected $completenessDataType = '';
  
  public $reproducible;

  
  public function setBuildFinishedOn($buildFinishedOn)
  {
    $this->buildFinishedOn = $buildFinishedOn;
  }
  
  public function getBuildFinishedOn()
  {
    return $this->buildFinishedOn;
  }
  
  public function setBuildInvocationId($buildInvocationId)
  {
    $this->buildInvocationId = $buildInvocationId;
  }
  
  public function getBuildInvocationId()
  {
    return $this->buildInvocationId;
  }
  
  public function setBuildStartedOn($buildStartedOn)
  {
    $this->buildStartedOn = $buildStartedOn;
  }
  
  public function getBuildStartedOn()
  {
    return $this->buildStartedOn;
  }
  
  public function setCompleteness(Completeness $completeness)
  {
    $this->completeness = $completeness;
  }
  
  public function getCompleteness()
  {
    return $this->completeness;
  }
  
  public function setReproducible($reproducible)
  {
    $this->reproducible = $reproducible;
  }
  
  public function getReproducible()
  {
    return $this->reproducible;
  }
}


class_alias(Metadata::class, 'Google_Service_ContainerAnalysis_Metadata');
