<?php


namespace Google\Service\Dataform;

class NotebookAction extends \Google\Model
{
  
  public $contents;
  
  public $jobId;

  
  public function setContents($contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
  }
  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
}


class_alias(NotebookAction::class, 'Google_Service_Dataform_NotebookAction');
