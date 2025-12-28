<?php


namespace Google\Service\Dataproc;

class DiagnoseClusterRequest extends \Google\Collection
{
  
  public const TARBALL_ACCESS_TARBALL_ACCESS_UNSPECIFIED = 'TARBALL_ACCESS_UNSPECIFIED';
  
  public const TARBALL_ACCESS_GOOGLE_CLOUD_SUPPORT = 'GOOGLE_CLOUD_SUPPORT';
  
  public const TARBALL_ACCESS_GOOGLE_DATAPROC_DIAGNOSE = 'GOOGLE_DATAPROC_DIAGNOSE';
  protected $collection_key = 'yarnApplicationIds';
  protected $diagnosisIntervalType = Interval::class;
  protected $diagnosisIntervalDataType = '';
  
  public $job;
  
  public $jobs;
  
  public $tarballAccess;
  
  public $tarballGcsDir;
  
  public $yarnApplicationId;
  
  public $yarnApplicationIds;

  
  public function setDiagnosisInterval(Interval $diagnosisInterval)
  {
    $this->diagnosisInterval = $diagnosisInterval;
  }
  
  public function getDiagnosisInterval()
  {
    return $this->diagnosisInterval;
  }
  
  public function setJob($job)
  {
    $this->job = $job;
  }
  
  public function getJob()
  {
    return $this->job;
  }
  
  public function setJobs($jobs)
  {
    $this->jobs = $jobs;
  }
  
  public function getJobs()
  {
    return $this->jobs;
  }
  
  public function setTarballAccess($tarballAccess)
  {
    $this->tarballAccess = $tarballAccess;
  }
  
  public function getTarballAccess()
  {
    return $this->tarballAccess;
  }
  
  public function setTarballGcsDir($tarballGcsDir)
  {
    $this->tarballGcsDir = $tarballGcsDir;
  }
  
  public function getTarballGcsDir()
  {
    return $this->tarballGcsDir;
  }
  
  public function setYarnApplicationId($yarnApplicationId)
  {
    $this->yarnApplicationId = $yarnApplicationId;
  }
  
  public function getYarnApplicationId()
  {
    return $this->yarnApplicationId;
  }
  
  public function setYarnApplicationIds($yarnApplicationIds)
  {
    $this->yarnApplicationIds = $yarnApplicationIds;
  }
  
  public function getYarnApplicationIds()
  {
    return $this->yarnApplicationIds;
  }
}


class_alias(DiagnoseClusterRequest::class, 'Google_Service_Dataproc_DiagnoseClusterRequest');
