<?php


namespace Google\Service\Dataflow;

class LaunchTemplateResponse extends \Google\Model
{
  protected $jobType = Job::class;
  protected $jobDataType = '';

  
  public function setJob(Job $job)
  {
    $this->job = $job;
  }
  
  public function getJob()
  {
    return $this->job;
  }
}


class_alias(LaunchTemplateResponse::class, 'Google_Service_Dataflow_LaunchTemplateResponse');
