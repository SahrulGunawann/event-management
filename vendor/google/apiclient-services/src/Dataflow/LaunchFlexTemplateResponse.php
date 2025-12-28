<?php


namespace Google\Service\Dataflow;

class LaunchFlexTemplateResponse extends \Google\Model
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


class_alias(LaunchFlexTemplateResponse::class, 'Google_Service_Dataflow_LaunchFlexTemplateResponse');
