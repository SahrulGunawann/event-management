<?php


namespace Google\Service\Dataform;

class BigQueryAction extends \Google\Model
{
  
  public $jobId;
  
  public $sqlScript;

  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
  
  public function setSqlScript($sqlScript)
  {
    $this->sqlScript = $sqlScript;
  }
  
  public function getSqlScript()
  {
    return $this->sqlScript;
  }
}


class_alias(BigQueryAction::class, 'Google_Service_Dataform_BigQueryAction');
