<?php


namespace Google\Service\Dataproc;

class SparkRuntimeInfo extends \Google\Model
{
  
  public $javaHome;
  
  public $javaVersion;
  
  public $scalaVersion;

  
  public function setJavaHome($javaHome)
  {
    $this->javaHome = $javaHome;
  }
  
  public function getJavaHome()
  {
    return $this->javaHome;
  }
  
  public function setJavaVersion($javaVersion)
  {
    $this->javaVersion = $javaVersion;
  }
  
  public function getJavaVersion()
  {
    return $this->javaVersion;
  }
  
  public function setScalaVersion($scalaVersion)
  {
    $this->scalaVersion = $scalaVersion;
  }
  
  public function getScalaVersion()
  {
    return $this->scalaVersion;
  }
}


class_alias(SparkRuntimeInfo::class, 'Google_Service_Dataproc_SparkRuntimeInfo');
