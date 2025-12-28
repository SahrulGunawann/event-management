<?php


namespace Google\Service\ToolResults;

class NonSdkApiUsageViolationReport extends \Google\Collection
{
  protected $collection_key = 'exampleApis';
  protected $exampleApisType = NonSdkApi::class;
  protected $exampleApisDataType = 'array';
  
  public $minSdkVersion;
  
  public $targetSdkVersion;
  
  public $uniqueApis;

  
  public function setExampleApis($exampleApis)
  {
    $this->exampleApis = $exampleApis;
  }
  
  public function getExampleApis()
  {
    return $this->exampleApis;
  }
  
  public function setMinSdkVersion($minSdkVersion)
  {
    $this->minSdkVersion = $minSdkVersion;
  }
  
  public function getMinSdkVersion()
  {
    return $this->minSdkVersion;
  }
  
  public function setTargetSdkVersion($targetSdkVersion)
  {
    $this->targetSdkVersion = $targetSdkVersion;
  }
  
  public function getTargetSdkVersion()
  {
    return $this->targetSdkVersion;
  }
  
  public function setUniqueApis($uniqueApis)
  {
    $this->uniqueApis = $uniqueApis;
  }
  
  public function getUniqueApis()
  {
    return $this->uniqueApis;
  }
}


class_alias(NonSdkApiUsageViolationReport::class, 'Google_Service_ToolResults_NonSdkApiUsageViolationReport');
