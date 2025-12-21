<?php


namespace Google\Service\Dataproc;

class Job extends \Google\Collection
{
  protected $collection_key = 'yarnApplications';
  
  public $done;
  
  public $driverControlFilesUri;
  
  public $driverOutputResourceUri;
  protected $driverSchedulingConfigType = DriverSchedulingConfig::class;
  protected $driverSchedulingConfigDataType = '';
  protected $flinkJobType = FlinkJob::class;
  protected $flinkJobDataType = '';
  protected $hadoopJobType = HadoopJob::class;
  protected $hadoopJobDataType = '';
  protected $hiveJobType = HiveJob::class;
  protected $hiveJobDataType = '';
  
  public $jobUuid;
  
  public $labels;
  protected $pigJobType = PigJob::class;
  protected $pigJobDataType = '';
  protected $placementType = JobPlacement::class;
  protected $placementDataType = '';
  protected $prestoJobType = PrestoJob::class;
  protected $prestoJobDataType = '';
  protected $pysparkJobType = PySparkJob::class;
  protected $pysparkJobDataType = '';
  protected $referenceType = JobReference::class;
  protected $referenceDataType = '';
  protected $schedulingType = JobScheduling::class;
  protected $schedulingDataType = '';
  protected $sparkJobType = SparkJob::class;
  protected $sparkJobDataType = '';
  protected $sparkRJobType = SparkRJob::class;
  protected $sparkRJobDataType = '';
  protected $sparkSqlJobType = SparkSqlJob::class;
  protected $sparkSqlJobDataType = '';
  protected $statusType = JobStatus::class;
  protected $statusDataType = '';
  protected $statusHistoryType = JobStatus::class;
  protected $statusHistoryDataType = 'array';
  protected $trinoJobType = TrinoJob::class;
  protected $trinoJobDataType = '';
  protected $yarnApplicationsType = YarnApplication::class;
  protected $yarnApplicationsDataType = 'array';

  
  public function setDone($done)
  {
    $this->done = $done;
  }
  
  public function getDone()
  {
    return $this->done;
  }
  
  public function setDriverControlFilesUri($driverControlFilesUri)
  {
    $this->driverControlFilesUri = $driverControlFilesUri;
  }
  
  public function getDriverControlFilesUri()
  {
    return $this->driverControlFilesUri;
  }
  
  public function setDriverOutputResourceUri($driverOutputResourceUri)
  {
    $this->driverOutputResourceUri = $driverOutputResourceUri;
  }
  
  public function getDriverOutputResourceUri()
  {
    return $this->driverOutputResourceUri;
  }
  
  public function setDriverSchedulingConfig(DriverSchedulingConfig $driverSchedulingConfig)
  {
    $this->driverSchedulingConfig = $driverSchedulingConfig;
  }
  
  public function getDriverSchedulingConfig()
  {
    return $this->driverSchedulingConfig;
  }
  
  public function setFlinkJob(FlinkJob $flinkJob)
  {
    $this->flinkJob = $flinkJob;
  }
  
  public function getFlinkJob()
  {
    return $this->flinkJob;
  }
  
  public function setHadoopJob(HadoopJob $hadoopJob)
  {
    $this->hadoopJob = $hadoopJob;
  }
  
  public function getHadoopJob()
  {
    return $this->hadoopJob;
  }
  
  public function setHiveJob(HiveJob $hiveJob)
  {
    $this->hiveJob = $hiveJob;
  }
  
  public function getHiveJob()
  {
    return $this->hiveJob;
  }
  
  public function setJobUuid($jobUuid)
  {
    $this->jobUuid = $jobUuid;
  }
  
  public function getJobUuid()
  {
    return $this->jobUuid;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setPigJob(PigJob $pigJob)
  {
    $this->pigJob = $pigJob;
  }
  
  public function getPigJob()
  {
    return $this->pigJob;
  }
  
  public function setPlacement(JobPlacement $placement)
  {
    $this->placement = $placement;
  }
  
  public function getPlacement()
  {
    return $this->placement;
  }
  
  public function setPrestoJob(PrestoJob $prestoJob)
  {
    $this->prestoJob = $prestoJob;
  }
  
  public function getPrestoJob()
  {
    return $this->prestoJob;
  }
  
  public function setPysparkJob(PySparkJob $pysparkJob)
  {
    $this->pysparkJob = $pysparkJob;
  }
  
  public function getPysparkJob()
  {
    return $this->pysparkJob;
  }
  
  public function setReference(JobReference $reference)
  {
    $this->reference = $reference;
  }
  
  public function getReference()
  {
    return $this->reference;
  }
  
  public function setScheduling(JobScheduling $scheduling)
  {
    $this->scheduling = $scheduling;
  }
  
  public function getScheduling()
  {
    return $this->scheduling;
  }
  
  public function setSparkJob(SparkJob $sparkJob)
  {
    $this->sparkJob = $sparkJob;
  }
  
  public function getSparkJob()
  {
    return $this->sparkJob;
  }
  
  public function setSparkRJob(SparkRJob $sparkRJob)
  {
    $this->sparkRJob = $sparkRJob;
  }
  
  public function getSparkRJob()
  {
    return $this->sparkRJob;
  }
  
  public function setSparkSqlJob(SparkSqlJob $sparkSqlJob)
  {
    $this->sparkSqlJob = $sparkSqlJob;
  }
  
  public function getSparkSqlJob()
  {
    return $this->sparkSqlJob;
  }
  
  public function setStatus(JobStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStatusHistory($statusHistory)
  {
    $this->statusHistory = $statusHistory;
  }
  
  public function getStatusHistory()
  {
    return $this->statusHistory;
  }
  
  public function setTrinoJob(TrinoJob $trinoJob)
  {
    $this->trinoJob = $trinoJob;
  }
  
  public function getTrinoJob()
  {
    return $this->trinoJob;
  }
  
  public function setYarnApplications($yarnApplications)
  {
    $this->yarnApplications = $yarnApplications;
  }
  
  public function getYarnApplications()
  {
    return $this->yarnApplications;
  }
}


class_alias(Job::class, 'Google_Service_Dataproc_Job');
