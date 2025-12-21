<?php


namespace Google\Service\Dataproc;

class ApplicationEnvironmentInfo extends \Google\Collection
{
  protected $collection_key = 'resourceProfiles';
  
  public $classpathEntries;
  
  public $hadoopProperties;
  
  public $metricsProperties;
  protected $resourceProfilesType = ResourceProfileInfo::class;
  protected $resourceProfilesDataType = 'array';
  protected $runtimeType = SparkRuntimeInfo::class;
  protected $runtimeDataType = '';
  
  public $sparkProperties;
  
  public $systemProperties;

  
  public function setClasspathEntries($classpathEntries)
  {
    $this->classpathEntries = $classpathEntries;
  }
  
  public function getClasspathEntries()
  {
    return $this->classpathEntries;
  }
  
  public function setHadoopProperties($hadoopProperties)
  {
    $this->hadoopProperties = $hadoopProperties;
  }
  
  public function getHadoopProperties()
  {
    return $this->hadoopProperties;
  }
  
  public function setMetricsProperties($metricsProperties)
  {
    $this->metricsProperties = $metricsProperties;
  }
  
  public function getMetricsProperties()
  {
    return $this->metricsProperties;
  }
  
  public function setResourceProfiles($resourceProfiles)
  {
    $this->resourceProfiles = $resourceProfiles;
  }
  
  public function getResourceProfiles()
  {
    return $this->resourceProfiles;
  }
  
  public function setRuntime(SparkRuntimeInfo $runtime)
  {
    $this->runtime = $runtime;
  }
  
  public function getRuntime()
  {
    return $this->runtime;
  }
  
  public function setSparkProperties($sparkProperties)
  {
    $this->sparkProperties = $sparkProperties;
  }
  
  public function getSparkProperties()
  {
    return $this->sparkProperties;
  }
  
  public function setSystemProperties($systemProperties)
  {
    $this->systemProperties = $systemProperties;
  }
  
  public function getSystemProperties()
  {
    return $this->systemProperties;
  }
}


class_alias(ApplicationEnvironmentInfo::class, 'Google_Service_Dataproc_ApplicationEnvironmentInfo');
