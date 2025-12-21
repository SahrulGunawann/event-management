<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1CreateEvaluationJobRequest extends \Google\Model
{
  protected $jobType = GoogleCloudDatalabelingV1beta1EvaluationJob::class;
  protected $jobDataType = '';

  
  public function setJob(GoogleCloudDatalabelingV1beta1EvaluationJob $job)
  {
    $this->job = $job;
  }
  
  public function getJob()
  {
    return $this->job;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1CreateEvaluationJobRequest::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1CreateEvaluationJobRequest');
