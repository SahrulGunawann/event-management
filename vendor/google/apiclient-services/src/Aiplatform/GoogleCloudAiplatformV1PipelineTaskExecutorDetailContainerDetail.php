<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PipelineTaskExecutorDetailContainerDetail extends \Google\Collection
{
  protected $collection_key = 'failedPreCachingCheckJobs';
  
  public $failedMainJobs;
  
  public $failedPreCachingCheckJobs;
  
  public $mainJob;
  
  public $preCachingCheckJob;

  
  public function setFailedMainJobs($failedMainJobs)
  {
    $this->failedMainJobs = $failedMainJobs;
  }
  
  public function getFailedMainJobs()
  {
    return $this->failedMainJobs;
  }
  
  public function setFailedPreCachingCheckJobs($failedPreCachingCheckJobs)
  {
    $this->failedPreCachingCheckJobs = $failedPreCachingCheckJobs;
  }
  
  public function getFailedPreCachingCheckJobs()
  {
    return $this->failedPreCachingCheckJobs;
  }
  
  public function setMainJob($mainJob)
  {
    $this->mainJob = $mainJob;
  }
  
  public function getMainJob()
  {
    return $this->mainJob;
  }
  
  public function setPreCachingCheckJob($preCachingCheckJob)
  {
    $this->preCachingCheckJob = $preCachingCheckJob;
  }
  
  public function getPreCachingCheckJob()
  {
    return $this->preCachingCheckJob;
  }
}


class_alias(GoogleCloudAiplatformV1PipelineTaskExecutorDetailContainerDetail::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PipelineTaskExecutorDetailContainerDetail');
