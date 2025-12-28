<?php


namespace Google\Service\Bigquery;

class JobConfiguration extends \Google\Model
{
  protected $copyType = JobConfigurationTableCopy::class;
  protected $copyDataType = '';
  
  public $dryRun;
  protected $extractType = JobConfigurationExtract::class;
  protected $extractDataType = '';
  
  public $jobTimeoutMs;
  
  public $jobType;
  
  public $labels;
  protected $loadType = JobConfigurationLoad::class;
  protected $loadDataType = '';
  
  public $maxSlots;
  protected $queryType = JobConfigurationQuery::class;
  protected $queryDataType = '';
  
  public $reservation;

  
  public function setCopy(JobConfigurationTableCopy $copy)
  {
    $this->copy = $copy;
  }
  
  public function getCopy()
  {
    return $this->copy;
  }
  
  public function setDryRun($dryRun)
  {
    $this->dryRun = $dryRun;
  }
  
  public function getDryRun()
  {
    return $this->dryRun;
  }
  
  public function setExtract(JobConfigurationExtract $extract)
  {
    $this->extract = $extract;
  }
  
  public function getExtract()
  {
    return $this->extract;
  }
  
  public function setJobTimeoutMs($jobTimeoutMs)
  {
    $this->jobTimeoutMs = $jobTimeoutMs;
  }
  
  public function getJobTimeoutMs()
  {
    return $this->jobTimeoutMs;
  }
  
  public function setJobType($jobType)
  {
    $this->jobType = $jobType;
  }
  
  public function getJobType()
  {
    return $this->jobType;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLoad(JobConfigurationLoad $load)
  {
    $this->load = $load;
  }
  
  public function getLoad()
  {
    return $this->load;
  }
  
  public function setMaxSlots($maxSlots)
  {
    $this->maxSlots = $maxSlots;
  }
  
  public function getMaxSlots()
  {
    return $this->maxSlots;
  }
  
  public function setQuery(JobConfigurationQuery $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setReservation($reservation)
  {
    $this->reservation = $reservation;
  }
  
  public function getReservation()
  {
    return $this->reservation;
  }
}


class_alias(JobConfiguration::class, 'Google_Service_Bigquery_JobConfiguration');
