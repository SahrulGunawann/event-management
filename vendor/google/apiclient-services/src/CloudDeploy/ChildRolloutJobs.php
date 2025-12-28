<?php


namespace Google\Service\CloudDeploy;

class ChildRolloutJobs extends \Google\Collection
{
  protected $collection_key = 'createRolloutJobs';
  protected $advanceRolloutJobsType = Job::class;
  protected $advanceRolloutJobsDataType = 'array';
  protected $createRolloutJobsType = Job::class;
  protected $createRolloutJobsDataType = 'array';

  
  public function setAdvanceRolloutJobs($advanceRolloutJobs)
  {
    $this->advanceRolloutJobs = $advanceRolloutJobs;
  }
  
  public function getAdvanceRolloutJobs()
  {
    return $this->advanceRolloutJobs;
  }
  
  public function setCreateRolloutJobs($createRolloutJobs)
  {
    $this->createRolloutJobs = $createRolloutJobs;
  }
  
  public function getCreateRolloutJobs()
  {
    return $this->createRolloutJobs;
  }
}


class_alias(ChildRolloutJobs::class, 'Google_Service_CloudDeploy_ChildRolloutJobs');
